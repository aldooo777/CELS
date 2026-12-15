<?php

namespace App\Http\Controllers\Kampus;

use App\Http\Controllers\Controller;
use App\Models\Campus;
use App\Models\Payment;
use App\Models\Subscription;
use App\Services\MidtransSnapService;
use App\Notifications\CelsActivityNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class BillingController extends Controller
{
    public function index(Request $request): View
    {
        $campus = $this->verifiedCampus($request);
        return view('kampus.billing.index', [
            'campus' => $campus,
            'plans' => config('midtrans.plans'),
            'payments' => Payment::where('campus_id', $campus->id)->latest()->paginate(10),
            'nextSubscription' => Subscription::where('campus_id', $campus->id)
                ->whereIn('status', ['active', 'scheduled'])
                ->whereDate('starts_at', '>', now()->toDateString())
                ->orderBy('starts_at')->first(),
        ]);
    }

    public function checkout(Request $request, MidtransSnapService $midtrans): RedirectResponse
    {
        $campus = $this->verifiedCampus($request);
        $data = $request->validate(['plan' => ['required', 'in:semester,tahunan']]);

        // Satu transaksi pending yang masih bisa dibayar dipakai ulang agar tidak membuat order ganda.
        $existing = Payment::where('campus_id', $campus->id)
            ->where('plan', $data['plan'])->where('status', 'pending')
            ->whereNotNull('redirect_url')->latest()->first();

        if ($existing) {
            return redirect()->away($existing->redirect_url);
        }

        try {
            $payment = $midtrans->createPayment($campus, $data['plan']);
            return redirect()->away($payment->redirect_url);
        } catch (Throwable $e) {
            report($e);
            return back()->withErrors(['payment' => 'Halaman pembayaran belum dapat dibuat. Periksa konfigurasi Midtrans Sandbox dan coba kembali.']);
        }
    }

    public function result(Request $request, MidtransSnapService $midtrans): View
    {
        $campus = $this->verifiedCampus($request);
        $orderId = $request->query('order_id');
        $payment = Payment::where('campus_id', $campus->id)->where('order_id', $orderId)->firstOrFail();

        // Halaman redirect bukan bukti pembayaran. Cek status ke API Midtrans, webhook tetap sumber konfirmasi utama.
        try {
            $status = $midtrans->getTransactionStatus($payment->order_id);
            $this->applyVerifiedStatus($payment, $status);
            $payment->refresh()->load('subscription');
        } catch (Throwable $e) {
            report($e);
        }

        $payment->loadMissing('subscription');

        return view('kampus.billing.result', compact('payment'));
    }

    /** Pemeriksaan manual untuk transaksi lama yang settlement-nya belum diterima melalui webhook. */
    public function reconcile(Request $request, Payment $payment, MidtransSnapService $midtrans): RedirectResponse
    {
        $campus = $this->verifiedCampus($request);
        abort_unless($payment->campus_id === $campus->id, 404);

        if ($payment->status === 'paid') {
            return back()->with('success', 'Pembayaran ini sudah terkonfirmasi.');
        }

        try {
            $status = $midtrans->getTransactionStatus($payment->order_id);
            $this->applyVerifiedStatus($payment, $status);
            $payment->refresh();

            return back()->with($payment->status === 'paid' ? 'success' : 'info',
                $payment->status === 'paid'
                    ? 'Pembayaran berhasil diverifikasi dan akses Premium telah diperbarui.'
                    : 'Status transaksi saat ini: '.strtoupper($payment->status).'.');
        } catch (Throwable $e) {
            report($e);
            return back()->withErrors(['payment' => 'Status pembayaran belum dapat diverifikasi. Coba kembali beberapa saat lagi.']);
        }
    }

    public function notification(Request $request, MidtransSnapService $midtrans): JsonResponse
    {
        $payload = $request->all();
        if (! $midtrans->verifyNotificationSignature($payload)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $payment = Payment::where('order_id', $payload['order_id'])->first();
        if (! $payment) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        try {
            // Ambil status langsung dari API Midtrans untuk menghindari pemrosesan body notifikasi yang usang.
            $status = $midtrans->getTransactionStatus($payment->order_id);
            $this->applyVerifiedStatus($payment, $status);
        } catch (Throwable $e) {
            report($e);
            return response()->json(['message' => 'Unable to verify transaction'], 503);
        }

        return response()->json(['message' => 'Notification processed']);
    }

    private function applyVerifiedStatus(Payment $payment, array $status): void
    {
        // Pastikan respons status benar-benar milik order dan nominal yang tercatat di CELS.
        if (($status['order_id'] ?? null) !== $payment->order_id) {
            throw new \RuntimeException('Order ID dari Midtrans tidak cocok dengan transaksi CELS.');
        }

        if (! isset($status['gross_amount'])
            || abs(((float) $status['gross_amount']) - (float) $payment->amount) > 0.001) {
            throw new \RuntimeException('Nominal transaksi dari Midtrans tidak cocok dengan transaksi CELS.');
        }

        DB::transaction(function () use ($payment, $status) {
            $locked = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();
            $transactionStatus = $status['transaction_status'] ?? 'unknown';
            $fraudStatus = strtoupper($status['fraud_status'] ?? 'ACCEPT');

            $locked->update([
                'gateway_status' => $transactionStatus,
                'transaction_id' => $status['transaction_id'] ?? $locked->transaction_id,
                'payment_type' => $status['payment_type'] ?? $locked->payment_type,
                'gateway_payload' => $status,
            ]);

            // Idempotensi: transaksi yang sudah dibayar tidak membuat langganan kedua kalinya.
            if ($locked->status === 'paid') {
                return;
            }

            $isPaid = in_array($transactionStatus, ['settlement', 'capture'], true)
                && ($transactionStatus !== 'capture' || $fraudStatus === 'ACCEPT');

            if ($isPaid) {
                $campus = Campus::whereKey($locked->campus_id)->lockForUpdate()->firstOrFail();
                $plan = config('midtrans.plans.'.$locked->plan);
                if (! is_array($plan) || empty($plan['months'])) {
                    throw new \RuntimeException('Konfigurasi paket langganan tidak valid.');
                }

                $today = now()->startOfDay();
                $lastEntitlementDay = null;

                // Sisa trial tidak hangus jika kampus membeli Premium sebelum trial berakhir.
                if ($campus->status === 'uji_coba' && $campus->trial_ends_at
                    && $campus->trial_ends_at->copy()->startOfDay()->gte($today)) {
                    $lastEntitlementDay = $campus->trial_ends_at->copy()->startOfDay();
                }

                // Perpanjangan dimulai setelah langganan terjadwal/aktif terakhir berakhir.
                $lastSubscriptionEnd = Subscription::where('campus_id', $campus->id)
                    ->whereIn('status', ['active', 'scheduled'])
                    ->max('ends_at');
                if ($lastSubscriptionEnd) {
                    $lastSubscriptionEnd = \Illuminate\Support\Carbon::parse($lastSubscriptionEnd)->startOfDay();
                    if ($lastEntitlementDay === null || $lastSubscriptionEnd->gt($lastEntitlementDay)) {
                        $lastEntitlementDay = $lastSubscriptionEnd;
                    }
                }

                // Data langganan lama tetap dihormati jika belum memiliki baris subscriptions.
                if ($campus->status === 'berlangganan' && $campus->subscription_ends_at
                    && $campus->subscription_ends_at->copy()->startOfDay()->gte($today)
                    && ($lastEntitlementDay === null || $campus->subscription_ends_at->gt($lastEntitlementDay))) {
                    $lastEntitlementDay = $campus->subscription_ends_at->copy()->startOfDay();
                }

                $start = $lastEntitlementDay ? $lastEntitlementDay->copy()->addDay() : $today->copy();
                $end = $start->copy()->addMonthsNoOverflow($plan['months'])->subDay();
                $subscriptionStatus = $start->gt($today) ? 'scheduled' : 'active';

                $subscription = Subscription::create([
                    'campus_id' => $campus->id,
                    'plan' => $locked->plan,
                    'amount' => $locked->amount,
                    'starts_at' => $start,
                    'ends_at' => $end,
                    'status' => $subscriptionStatus,
                ]);

                $locked->update([
                    'status' => 'paid',
                    'subscription_id' => $subscription->id,
                    'paid_at' => now(),
                ]);
                $campus->update([
                    // Jangan mematikan status trial sebelum tanggal mulai paket berbayar.
                    'status' => $start->gt($today) && $campus->status === 'uji_coba'
                        ? 'uji_coba'
                        : 'berlangganan',
                    'subscription_plan' => 'premium',
                    'subscription_ends_at' => $end,
                ]);

                $campus->users()->where('role', \App\Models\User::ROLE_ADMIN_KAMPUS)->get()
                    ->each(fn ($admin) => $admin->notify(new CelsActivityNotification(
                        'Pembayaran Premium berhasil',
                        'Pembayaran '.$locked->order_id.' sebesar Rp'.number_format($locked->amount, 0, ',', '.').' telah terverifikasi. Akses Premium '.$subscriptionStatus.'.',
                        route('kampus.billing.index', [], false),
                        'bi-credit-card',
                        'success',
                    )));
                return;
            }

            $mapped = match ($transactionStatus) {
                'expire' => 'expired',
                'cancel', 'deny', 'failure' => 'failed',
                default => 'pending',
            };
            $locked->update(['status' => $mapped]);
        });
    }

    private function verifiedCampus(Request $request): Campus
    {
        $campus = $request->user()?->campus;
        abort_unless($request->user()?->isAdminKampus() && $campus && $campus->isInServiceRegion()
            && in_array($campus->status, ['uji_coba', 'berlangganan', 'gratis', 'nonaktif'], true), 403);
        return $campus;
    }
}
