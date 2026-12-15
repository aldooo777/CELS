@extends('layouts.app')
@section('title', 'Status Pembayaran')
@section('content')
<div class="card border-0 shadow-sm mx-auto" style="max-width: 640px">
    <div class="card-body p-4 text-center">
        @if ($payment->status === 'paid')
            <i class="bi bi-check-circle-fill text-success display-3"></i>
            <h3 class="mt-3">Pembayaran berhasil</h3>
            @if ($payment->subscription && $payment->subscription->starts_at->isFuture())
                <p class="text-muted">Pembayaran berhasil diverifikasi. Paket Premium dijadwalkan mulai {{ $payment->subscription->starts_at->translatedFormat('d F Y') }} dan berlaku sampai {{ $payment->subscription->ends_at->translatedFormat('d F Y') }}. Akses trial atau paket sebelumnya tetap berjalan sampai tanggal mulai tersebut.</p>
            @else
                <p class="text-muted">Pembayaran berhasil diverifikasi dan paket Premium telah aktif.</p>
            @endif
        @elseif ($payment->status === 'pending')
            <i class="bi bi-hourglass-split text-warning display-3"></i>
            <h3 class="mt-3">Pembayaran sedang diproses</h3>
            <p class="text-muted">Jika pembayaran sudah dilakukan, tunggu notifikasi Midtrans atau muat ulang halaman ini beberapa saat lagi.</p>
        @else
            <i class="bi bi-exclamation-circle text-secondary display-3"></i>
            <h3 class="mt-3">Pembayaran belum berhasil</h3>
            <p class="text-muted">Status transaksi: {{ $payment->status }}.</p>
        @endif
        <div class="border rounded p-3 text-start my-3">
            <div class="d-flex justify-content-between"><span>Nomor pesanan</span><strong>{{ $payment->order_id }}</strong></div>
            <div class="d-flex justify-content-between mt-2"><span>Jumlah</span><strong>Rp{{ number_format($payment->amount, 0, ',', '.') }}</strong></div>
        </div>
        <a href="{{ route('kampus.billing.index') }}" class="btn btn-cels-cta">Kembali ke Langganan</a>
    </div>
</div>
@endsection
