@extends('layouts.app')
@section('title', 'Rekap Pendaftar')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div><h3 class="mb-1">Rekap Pendaftar</h3><p class="text-muted mb-0">Ringkasan seluruh pendaftaran pada program milik kampus.</p></div>
    <a href="{{ route('kampus.reports.export') }}" class="btn btn-success"><i class="bi bi-file-earmark-excel me-1"></i> Ekspor Excel / CSV</a>
</div>
<div class="row g-3 mb-4">
@foreach ([['Total Pendaftar', $summary['total']], ['Diajukan', $summary['diajukan']], ['Diproses', $summary['diproses']], ['Disetujui', $summary['disetujui']], ['Ditolak', $summary['ditolak']]] as [$label, $value])
<div class="col-6 col-md"><div class="card h-100"><div class="card-body"><div class="fs-3 fw-semibold">{{ $value }}</div><div class="small text-muted">{{ $label }}</div></div></div></div>
@endforeach
</div>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
<thead class="table-light"><tr><th>Tanggal</th><th>Mahasiswa</th><th>Program</th><th>Status</th><th></th></tr></thead><tbody>
@forelse ($applications as $a)
<tr><td>{{ $a->created_at->format('d/m/Y') }}</td><td>{{ $a->student->name }}<br><small class="text-muted">{{ $a->student->nim }} · {{ $a->student->prodi }}</small></td><td>{{ $a->program->title }}</td><td>{{ $a->statusLabel() }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('kampus.applications.show', $a) }}">Detail</a></td></tr>
@empty
<tr><td colspan="5" class="text-center text-muted py-4">Belum ada data pendaftar.</td></tr>
@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $applications->links('pagination::bootstrap-5') }}</div>
@endsection
