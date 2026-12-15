<?php $__env->startSection('title', 'Notifikasi'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="mb-1">Notifikasi</h3>
        <p class="text-muted mb-0">Informasi terbaru terkait aktivitas akun CELS Anda.</p>
    </div>
    <?php if($unreadCount > 0): ?>
        <form method="POST" action="<?php echo e(route('notifications.read-all')); ?>">
            <?php echo csrf_field(); ?>
            <button class="btn btn-outline-primary btn-sm" type="submit"><i class="bi bi-check2-all me-1"></i>Tandai semua dibaca</button>
        </form>
    <?php endif; ?>
</div>
<div class="card border-0 shadow-sm">
    <div class="list-group list-group-flush">
        <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php ($data = $notification->data); ?>
            <div class="list-group-item p-3 <?php echo e($notification->read_at ? '' : 'bg-light'); ?>">
                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-circle bg-white border d-flex align-items-center justify-content-center flex-shrink-0" style="width:42px;height:42px">
                        <i class="bi <?php echo e($data['icon'] ?? 'bi-bell'); ?> text-<?php echo e($data['type'] ?? 'primary'); ?> fs-5"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <strong><?php echo e($data['title'] ?? 'Notifikasi CELS'); ?></strong>
                            <small class="text-muted"><?php echo e($notification->created_at->diffForHumans()); ?></small>
                        </div>
                        <p class="mb-2 mt-1 text-muted"><?php echo e($data['message'] ?? 'Ada informasi baru pada akun CELS Anda.'); ?></p>
                        <div class="d-flex align-items-center gap-3">
                            <form method="POST" action="<?php echo e(route('notifications.read', $notification->id)); ?>">
                                <?php echo csrf_field(); ?>
                                <button class="btn btn-link p-0 text-decoration-none small" type="submit"><?php echo e($notification->read_at ? 'Lihat detail' : 'Baca dan lihat detail'); ?></button>
                            </form>
                            <?php if (! ($notification->read_at)): ?>
                                <span class="badge text-bg-primary">Belum dibaca</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="text-center text-muted py-5">
                <i class="bi bi-bell-slash fs-1 d-block mb-2"></i>
                Belum ada notifikasi.
            </div>
        <?php endif; ?>
    </div>
</div>
<div class="mt-3"><?php echo e($notifications->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/notifications/index.blade.php ENDPATH**/ ?>