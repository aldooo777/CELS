@extends('layouts.app')
@section('title', 'Dashboard Kampus')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">{{ $campus->name }}</h3>
        <span class="badge-cels-secondary">Paket {{ $campus->effectivePlanLabel() }}</span>
        @if ($campus->status === 'uji_coba' && $campus->hasPremiumAccess() && $campus->trial_ends_at)
            <small class="text-muted d-block">Masa uji coba Premium sampai {{ $campus->trial_ends_at->translatedFormat('d F Y') }}. Setelah itu akun tetap dapat menggunakan Paket Gratis.</small>
        @endif
        @if ($campus->status === 'uji_coba' && $campus->trial_ends_at)
            <small class="text-muted">berakhir {{ $campus->trial_ends_at->translatedFormat('d F Y') }} ({{ (int) now()->startOfDay()->diffInDays($campus->trial_ends_at) }} hari lagi)</small>
        @endif
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('kampus.programs.index') }}" class="btn btn-outline-primary btn-sm">Kelola Lowongan</a>
    @if ($hasPremium) <a href="{{ route('kampus.reports.index') }}" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel me-1"></i> Rekap & Ekspor Excel</a> @else <a href="{{ route('kampus.billing.index') }}" class="btn btn-outline-success btn-sm">Lihat fitur Premium</a><span class="small text-muted align-self-center">Paket Gratis: maksimal 3 lowongan aktif.</span> @endif
</div>
@if ($hasPremium)
<div class="row g-3 mb-4">
    @foreach ([
        ['Total program', $premiumStats['programCount'], 'briefcase', route('kampus.programs.index')],
        ['Program dibuka', $premiumStats['openCount'], 'door-open', route('kampus.programs.index')],
        ['Pendaftar baru', $premiumStats['newCount'], 'inbox', null],
        ['Disetujui', $premiumStats['approvedCount'], 'check2-circle', null],
        ['Mahasiswa terverifikasi', $premiumStats['verifiedCount'], 'person-check', route('kampus.students.index', ['filter' => 'sudah'])],
        ['Mahasiswa belum terverifikasi', $premiumStats['unverifiedCount'], 'person-exclamation', route('kampus.students.index', ['filter' => 'belum'])],
    ] as [$label, $value, $icon, $link])
        <div class="col-6 col-lg">
            <div class="card stat-card h-100"><div class="card-body">
                <i class="bi bi-{{ $icon }} text-primary fs-4"></i>
                <div class="display-6">{{ $value }}</div>
                <div class="small text-muted">@if($link)<a href="{{ $link }}" class="stretched-link text-reset">{{ $label }}</a>@else{{ $label }}@endif</div>
            </div></div>
        </div>
    @endforeach
</div>
@else
<div class="alert alert-light border mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div><strong>Anda menggunakan Paket Gratis.</strong><br><span class="small text-muted">Kelola hingga 3 lowongan aktif, terima pendaftaran, periksa dokumen, dan umumkan hasil seleksi. Direktori/verifikasi mahasiswa, impor massal, rekap, ekspor, dan statistik tersedia di Paket Premium.</span></div>
        <a href="{{ route('kampus.billing.index') }}" class="btn btn-outline-success btn-sm">Bandingkan Paket</a>
    </div>
</div>
@endif

<div class="card"><div class="card-body">
    <h5>Pendaftaran terbaru</h5>
    <div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Mahasiswa</th><th>Program</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
        <tbody>
                @forelse ($latest as $a)
            <tr data-href="{{ route('kampus.applications.show', $a) }}">
                <td>{{ $a->student->name }}<br><small class="text-muted">{{ $a->student->nim }} · {{ $a->student->prodi }}</small></td>
                <td>{{ $a->program->title }}</td>
                <td>{{ $a->created_at->format('d/m/Y') }}</td>
                <td>@include('partials.application-badge', ['application' => $a])</td>
                <td><a href="{{ route('kampus.applications.show', $a) }}" class="btn btn-sm btn-outline-primary">Periksa</a></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-muted text-center py-3">Belum ada pendaftaran.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div></div>
@include('partials.recent-notifications', ['items' => $latestNotifications])
@endsection
