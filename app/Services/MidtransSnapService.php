<?php

namespace App\Services;

use App\Models\Campus;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class MidtransSnapService
{
    public function createPayment(Campus $campus, string $plan): Payment
    {
        $plans = config('midtrans.plans');
        abort_unless(isset($plans[$plan]), 422, 'Paket langganan tidak valid.');

        $settings = config('midtrans');
        if (empty($settings['server_key']) || empty($settings['signature_key'])) {
            throw new RuntimeException('Server Key dan Signature Secret Key Midtrans wajib dikonfigurasi pada file .env sebelum pembayaran diaktifkan.');
        }

        $definition = $plans[$plan];
        $payment = Payment::create([
            'campus_id' => $campus->id,
            'order_id' => 'CELS-'.now()->format('YmdHis').'-'.Str::upper(Str::random(8)),
            'plan' => $plan,
            'amount' => $definition['amount'],
            'status' => 'pending',
        ]);

        $baseUrl = $settings['is_production']
            ? 'https://app.midtrans.com'
            : 'https://app.sandbox.midtrans.com';

        $response = Http::withBasicAuth($settings['server_key'], '')
            ->acceptJson()->asJson()->timeout(20)
            ->post($baseUrl.'/snap/v1/transactions', [
                'transaction_details' => [
                    'order_id' => $payment->order_id,
                    'gross_amount' => $payment->amount,
                ],
                'item_details' => [[
                    'id' => $plan,
                    'price' => $payment->amount,
                    'quantity' => 1,
                    'name' => $definition['label'].' CELS',
                ]],
                'customer_details' => [
                    'first_name' => $campus->name,
                    'email' => $campus->users()->where('role', 'admin_kampus')->value('email'),
                ],
                'callbacks' => [
                    'finish' => route('kampus.billing.result', ['order_id' => $payment->order_id]),
                ],
            ]);

        if (! $response->successful() || ! $response->json('token') || ! $response->json('redirect_url')) {
            $payment->update(['status' => 'failed', 'gateway_payload' => $response->json()]);
            throw new RuntimeException('Midtrans gagal membuat halaman pembayaran: '.($response->json('error_messages.0') ?? $response->body()));
        }

        $payment->update([
            'snap_token' => $response->json('token'),
            'redirect_url' => $response->json('redirect_url'),
            'gateway_payload' => $response->json(),
        ]);

        return $payment->fresh();
    }


public function getTransactionStatus(string $orderId): array
{
    $settings = config('midtrans');

    // Midtrans dapat membatasi izin tiap Server Key. Gunakan key khusus
    // untuk pemeriksaan status jika tersedia; fallback menjaga kompatibilitas
    // instalasi lama yang hanya memiliki MIDTRANS_SERVER_KEY.
    $statusServerKey = $settings['status_server_key'] ?? $settings['server_key'] ?? null;

    if (empty($statusServerKey)) {
        throw new RuntimeException(
            'Midtrans Status Server Key belum dikonfigurasi. Isi MIDTRANS_STATUS_SERVER_KEY.'
        );
    }

    $baseUrl = $settings['is_production']
        ? 'https://api.midtrans.com'
        : 'https://api.sandbox.midtrans.com';

    $response = Http::withBasicAuth(
            $statusServerKey,
            ''
        )
        ->acceptJson()
        ->withHeaders([
            'Content-Type' => 'application/json',
        ])
        ->timeout(20)
        ->get(
            $baseUrl.'/v2/'.rawurlencode($orderId).'/status'
        );

    $result = $response->json();

    // Tampilkan informasi error asli dari Midtrans.
    if (! $response->successful()) {
        $message = is_array($result)
            ? (
                $result['status_message']
                ?? $result['error_messages'][0]
                ?? 'Tidak ada detail error dari Midtrans.'
            )
            : 'Respons bukan JSON yang valid.';

        if ($response->status() === 403) {
            $message .= ' Periksa MIDTRANS_STATUS_SERVER_KEY: gunakan Server Key Sandbox yang aktif dan pastikan memiliki izin Read untuk Transaction Status.';
        } elseif ($response->status() === 401) {
            $message .= ' Periksa apakah Server Key sesuai dengan environment Sandbox/Production.';
        }

        throw new RuntimeException(
            'Midtrans Get Status gagal. HTTP: '
            .$response->status()
            .' | Pesan: '.$message
        );
    }

    // Pastikan respons API valid.
    if (! is_array($result)
        || empty($result['order_id'])
        || empty($result['transaction_status'])
        || ! isset($result['gross_amount'])) {

        throw new RuntimeException(
            'Respons status transaksi Midtrans tidak lengkap.'
        );
    }

    return $result;
}


    public function verifyNotificationSignature(array $payload): bool
    {
        $secret = config('midtrans.signature_key');
        if (! $secret || empty($payload['signature_key']) || empty($payload['order_id']) || empty($payload['status_code']) || ! isset($payload['gross_amount'])) {
            return false;
        }

        $expected = hash('sha512', $payload['order_id'].$payload['status_code'].$payload['gross_amount'].$secret);
        return hash_equals($expected, (string) $payload['signature_key']);
    }
}
