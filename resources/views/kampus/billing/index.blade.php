@extends('layouts.app')
@section('title', 'Paket dan Pembayaran')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="mb-1">Paket dan Pembayaran</h3>
        <p class="text-muted mb-0">{{ $campus->name }} · Paket saat ini: <strong>{{ $campus->effectivePlanLabel() }}</strong></p>
    </div>
    <a href="{{ route('kampus.dashboard') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Dashboard</a>
</div>
@if ($errors->has('payment'))
    <div class="alert alert-danger">{{ $errors->first('payment') }}</div>
@endif
@if ($campus->status === 'uji_coba' && $campus->hasPremiumAccess())
    <div class="alert alert-info">Masa uji coba Premium berlaku sampai {{ $campus->trial_ends_at?->translatedFormat('d F Y') }}. Jika membeli paket sekarang, masa langganan berbayar dimulai setelah masa uji coba berakhir.</div>
@endif
@if ($nextSubscription)
    <div class="alert alert-success">Paket Premium yang telah dibayar dijadwalkan mulai {{ $nextSubscription->starts_at->translatedFormat('d F Y') }} dan berlaku sampai {{ $nextSubscription->ends_at->translatedFormat('d F Y') }}.</div>
@endif
<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="card h-100 border-0 shadow-sm {{ ! $campus->hasPremiumAccess() ? 'border border-primary' : '' }}">
            <div class="card-body p-4">
                <span class="badge text-bg-secondary mb-2">Paket Gratis</span>
                <h4>Dasar pengelolaan PDLK</h4>
                <div class="display-6 fw-bold mb-2">Rp0</div>
                <p class="text-muted">Untuk kampus yang membutuhkan fitur publikasi dan seleksi dasar.</p>
                <ul class="small ps-3 mb-3">
                    <li>Profil perguruan tinggi</li>
                    <li>Maksimal 3 lowongan aktif</li>
                    <li>Menerima dan melihat pendaftaran pada setiap lowongan</li>
                    <li>Memeriksa CV dan dokumen pendaftar</li>
                    <li>Memperbarui status dan mengumumkan hasil seleksi</li>
                </ul>
                @if (! $campus->hasPremiumAccess())
                    <span class="badge text-bg-primary">Paket yang digunakan saat ini</span>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <span class="badge text-bg-success mb-2">Paket Premium</span>
                <h4>Pengelolaan PDLK lebih lengkap</h4>
                <p class="text-muted">Seluruh fitur Gratis, ditambah kapasitas publikasi dan pengelolaan data.</p>
                <ul class="small ps-3 mb-0">
                    <li>Lowongan aktif tanpa batas</li>
                    <li>Rekap data pendaftar</li>
                    <li>Ekspor data pendaftar ke Excel / CSV</li>
                    <li>Dashboard statistik pendaftaran dan seleksi</li>
                    <li>Direktori dan verifikasi data mahasiswa</li>
                    <li>Impor mahasiswa secara massal melalui Excel / CSV</li>
                    <li>Logbook, penilaian, evaluasi, dan riwayat kegiatan <span class="text-muted">(Segera Hadir)</span></li>
                    <li>Bantuan teknis prioritas <span class="text-muted">(sesuai kesiapan layanan)</span></li>
                </ul>
                @if ($campus->hasPremiumAccess())
                    <span class="badge text-bg-success mt-3">Paket Premium aktif</span>
                @endif
            </div>
        </div>
    </div>
</div>
<div class="row g-3 mb-4">
    @foreach ($plans as $key => $plan)
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4">
                    <span class="badge text-bg-success mb-2">Premium</span>
                    <h4>{{ $plan['label'] }}</h4>
                    <div class="display-6 fw-bold mb-2">Rp{{ number_format($plan['amount'], 0, ',', '.') }}</div>
                    <p class="text-muted">Masa akses {{ $plan['months'] }} bulan. Mencakup seluruh fitur Gratis serta lowongan tanpa batas, rekap pendaftar, ekspor data, dan dashboard statistik.</p>
                    <form method="POST" action="{{ route('kampus.billing.checkout') }}">
                        @csrf
                        <input type="hidden" name="plan" value="{{ $key }}">
                        <button class="btn btn-cels-cta w-100" type="submit">Bayar dengan Midtrans</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
<div class="card">
    <div class="card-body">
        <h5 class="mb-3">Riwayat Pembayaran</h5>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Tanggal</th><th>Nomor Pesanan</th><th>Paket</th><th>Jumlah</th><th>Status</th></tr></thead>
                <tbody>
                @forelse ($payments as $payment)
                    <tr>
                        <td>{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                        <td><small>{{ $payment->order_id }}</small></td>
                        <td>{{ $plans[$payment->plan]['label'] ?? $payment->plan }}</td>
                        <td>Rp{{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td>
                            @php($badge = ['paid' => 'success', 'pending' => 'warning', 'failed' => 'danger', 'expired' => 'secondary'][$payment->status] ?? 'secondary')
                            <span class="badge text-bg-{{ $badge }}">{{ strtoupper($payment->status) }}</span>
                            @if ($payment->status === 'pending')
                                <form method="POST" action="{{ route('kampus.billing.reconcile', $payment) }}" class="mt-1">
                                    @csrf
                                    <button type="submit" class="btn btn-link btn-sm p-0">Periksa status</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada transaksi.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $payments->links() }}
    </div>
</div>
<div class="small text-muted mt-3">Pembayaran diproses melalui Midtrans. Paket Premium hanya diaktifkan setelah status transaksi terverifikasi di server CELS.</div>
@endsection
