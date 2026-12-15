<?php $__env->startSection('title', 'Dashboard Admin CELS'); ?>
<?php $__env->startSection('content'); ?>
<h3 class="mb-4">Dashboard Admin CELS</h3>
<div class="row g-3 mb-4">
    <?php $__currentLoopData = [
        ['Menunggu verifikasi', $pendingCount, 'hourglass-split', 'warning', route('admin.registrations.index')],
        ['Kampus uji coba', $trialCount, 'stopwatch', 'info', route('admin.campuses.index', ['status' => 'uji_coba'])],
        ['Kampus berlangganan', $subscribedCount, 'patch-check', 'success', route('admin.campuses.index', ['status' => 'berlangganan'])],
        ['Permintaan demo baru', $demoCount, 'envelope-paper', 'warning', route('admin.demo-requests.index')],
        ['Mahasiswa', $studentCount, 'people', 'primary', route('admin.students.index')],
        ['Program', $programCount, 'briefcase', 'primary', route('admin.programs.index')],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $icon, $color, $link]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-4 col-lg-2">
            <div class="card stat-card h-100"><div class="card-body">
                <i class="bi bi-<?php echo e($icon); ?> text-<?php echo e($color); ?> fs-4"></i>
                <div class="display-6"><?php echo e($value); ?></div>
                <div class="small text-muted"><?php if($link): ?><a href="<?php echo e($link); ?>" class="stretched-link text-reset"><?php echo e($label); ?></a><?php else: ?><?php echo e($label); ?><?php endif; ?></div>
            </div></div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="card"><div class="card-body">
    <h5>Pengajuan terbaru menunggu verifikasi</h5>
    <?php $__empty_1 = true; $__currentLoopData = $latestPending; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
            <div><b><?php echo e($r->campus->name); ?></b><br><small class="text-muted"><?php echo e($r->pic_name); ?> · <?php echo e($r->created_at->diffForHumans()); ?></small></div>
            <a href="<?php echo e(route('admin.registrations.show', $r)); ?>" class="btn btn-sm btn-primary">Periksa</a>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-muted mb-0">Tidak ada pengajuan yang menunggu.</p>
    <?php endif; ?>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>