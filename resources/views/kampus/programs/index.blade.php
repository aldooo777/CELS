@extends('layouts.app')
@section('title', 'Program')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h3 class="mb-0">Program PDLK</h3><small class="text-muted">Paket {{ auth()->user()->campus->effectivePlanLabel() }} · {{ auth()->user()->campus->hasPremiumAccess() ? 'Lowongan tanpa batas' : auth()->user()->campus->activePublishedProgramCount().'/3 lowongan aktif digunakan' }}</small></div>
    <a href="{{ route('kampus.programs.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Posting Program</a>
</div>
@if (!auth()->user()->campus->hasPremiumAccess() && auth()->user()->campus->activePublishedProgramCount() >= 3)
<div class="alert alert-warning">Batas 3 lowongan aktif pada Paket Gratis sudah tercapai. Tutup salah satu lowongan atau hubungi tim CELS untuk beralih ke Premium.</div>
@endif
<div class="btn-group mb-3">
    @foreach (['' => 'Semua', 'terbit' => 'Terbit', 'draf' => 'Draf'] as $k => $v)
        <a href="{{ route('kampus.programs.index', array_filter(['posting' => $k])) }}"
           class="btn btn-sm {{ $posting === $k ? 'btn-primary' : 'btn-outline-primary' }}">{{ $v }} ({{ $counts[$k] }})</a>
    @endforeach
</div>
<div class="card"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>Judul</th><th>Jenis</th><th>Deadline</th><th>Kuota</th><th>Pendaftar</th><th>Sasaran</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse ($programs as $p)
            <tr data-href="{{ route('kampus.programs.show', $p) }}">
                <td><a href="{{ route('kampus.programs.show', $p) }}" class="fw-semibold">{{ $p->title }}</a></td>
                <td>{{ $p->typeLabel() }}</td>
                <td>{{ $p->deadline->format('d/m/Y') }}</td>
                <td>{{ $p->approved_count }}/{{ $p->quota }}</td>
                <td>{{ $p->applications_count }} @if($p->pending_count)<span class="badge text-bg-warning">{{ $p->pending_count }} perlu ditinjau</span>@endif</td>
                <td class="small">{{ $p->isOpenForAll() ? 'Semua kampus' : 'Kampus sendiri' }}</td>
                <td>@include('partials.program-status', ['program' => $p])</td>
                <td class="text-end"><a href="{{ route('kampus.programs.edit', $p) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a></td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-muted py-4">Belum ada program. <a href="{{ route('kampus.programs.create') }}">Posting program pertama</a>.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<div class="mt-3">{{ $programs->links('pagination::bootstrap-5') }}</div>
@endsection
