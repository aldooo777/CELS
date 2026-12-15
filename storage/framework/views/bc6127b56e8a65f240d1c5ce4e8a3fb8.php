<?php $__env->startSection('title', 'Verifikasi Kampus'); ?>
<?php $__env->startSection('content'); ?>
<h3 class="mb-3">Verifikasi Pendaftaran Kampus</h3>
<ul class="nav nav-pills mb-3">
    <?php $__currentLoopData = ['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'semua' => 'Semua']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li class="nav-item"><a class="nav-link <?php if($status === $key): ?> active <?php endif; ?>" href="<?php echo e(route('admin.registrations.index', ['status' => $key])); ?>"><?php echo e($label); ?></a></li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul>
<div class="card"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>Kampus</th><th>PIC</th><th>Email institusi</th><th>Diajukan</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $registrations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr data-href="<?php echo e(route('admin.registrations.show', $r)); ?>">
                <td><?php echo e($r->campus->name); ?> <?php if (! ($r->campus->is_listed)): ?><span class="badge text-bg-light border">di luar daftar</span><?php endif; ?></td>
                <td><?php echo e($r->pic_name); ?><br><small class="text-muted"><?php echo e($r->pic_position); ?></small></td>
                <td><?php echo e($r->institution_email); ?></td>
                <td><?php echo e($r->created_at->format('d/m/Y')); ?></td>
                <td><span class="badge text-bg-<?php echo e(['menunggu'=>'warning','disetujui'=>'success','ditolak'=>'danger'][$r->status]); ?>"><?php echo e($r->statusLabel()); ?></span></td>
                <td><a href="<?php echo e(route('admin.registrations.show', $r)); ?>" class="btn btn-sm btn-outline-primary">Detail</a></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div></div>
<div class="mt-3"><?php echo e($registrations->links('pagination::bootstrap-5')); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/admin/registrations/index.blade.php ENDPATH**/ ?>