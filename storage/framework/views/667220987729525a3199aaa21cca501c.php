<div class="card border-0 shadow-sm mt-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Notifikasi terbaru</h5>
            <a href="<?php echo e(route('notifications.index')); ?>" class="small">Lihat semua</a>
        </div>
        <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php ($data = $item->data); ?>
            <div class="d-flex align-items-start gap-3 border-bottom py-2">
                <i class="bi <?php echo e($data['icon'] ?? 'bi-bell'); ?> text-<?php echo e($data['type'] ?? 'primary'); ?> fs-5 mt-1"></i>
                <div class="flex-grow-1">
                    <div class="d-flex flex-wrap justify-content-between gap-2">
                        <strong class="small"><?php echo e($data['title'] ?? 'Notifikasi CELS'); ?></strong>
                        <small class="text-muted"><?php echo e($item->created_at->diffForHumans()); ?></small>
                    </div>
                    <p class="small text-muted mb-1"><?php echo e($data['message'] ?? 'Ada informasi baru pada akun Anda.'); ?></p>
                    <?php if(! $item->read_at): ?>
                        <span class="badge text-bg-primary">Belum dibaca</span>
                    <?php endif; ?>
                    <form method="POST" action="<?php echo e(route('notifications.read', $item->id)); ?>" class="d-inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-link btn-sm p-0 ms-2">Lihat</button>
                    </form>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-muted small mb-0">Belum ada notifikasi.</p>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH D:\CELS\resources\views/partials/recent-notifications.blade.php ENDPATH**/ ?>