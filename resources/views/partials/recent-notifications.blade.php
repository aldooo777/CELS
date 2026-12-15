<div class="card border-0 shadow-sm mt-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Notifikasi terbaru</h5>
            <a href="{{ route('notifications.index') }}" class="small">Lihat semua</a>
        </div>
        @forelse ($items as $item)
            @php($data = $item->data)
            <div class="d-flex align-items-start gap-3 border-bottom py-2">
                <i class="bi {{ $data['icon'] ?? 'bi-bell' }} text-{{ $data['type'] ?? 'primary' }} fs-5 mt-1"></i>
                <div class="flex-grow-1">
                    <div class="d-flex flex-wrap justify-content-between gap-2">
                        <strong class="small">{{ $data['title'] ?? 'Notifikasi CELS' }}</strong>
                        <small class="text-muted">{{ $item->created_at->diffForHumans() }}</small>
                    </div>
                    <p class="small text-muted mb-1">{{ $data['message'] ?? 'Ada informasi baru pada akun Anda.' }}</p>
                    @if (! $item->read_at)
                        <span class="badge text-bg-primary">Belum dibaca</span>
                    @endif
                    <form method="POST" action="{{ route('notifications.read', $item->id) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-link btn-sm p-0 ms-2">Lihat</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-muted small mb-0">Belum ada notifikasi.</p>
        @endforelse
    </div>
</div>
