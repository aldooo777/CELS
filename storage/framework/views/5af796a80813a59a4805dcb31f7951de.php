<?php $__env->startSection('title', 'Rekap Pendaftar'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div><h3 class="mb-1">Rekap Pendaftar</h3><p class="text-muted mb-0">Ringkasan seluruh pendaftaran pada program milik kampus.</p></div>
    <a href="<?php echo e(route('kampus.reports.export')); ?>" class="btn btn-success"><i class="bi bi-file-earmark-excel me-1"></i> Ekspor Excel / CSV</a>
</div>
<div class="row g-3 mb-4">
<?php $__currentLoopData = [['Total Pendaftar', $summary['total']], ['Diajukan', $summary['diajukan']], ['Diproses', $summary['diproses']], ['Disetujui', $summary['disetujui']], ['Ditolak', $summary['ditolak']]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="col-6 col-md"><div class="card h-100"><div class="card-body"><div class="fs-3 fw-semibold"><?php echo e($value); ?></div><div class="small text-muted"><?php echo e($label); ?></div></div></div></div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
<thead class="table-light"><tr><th>Tanggal</th><th>Mahasiswa</th><th>Program</th><th>Status</th><th></th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<tr><td><?php echo e($a->created_at->format('d/m/Y')); ?></td><td><?php echo e($a->student->name); ?><br><small class="text-muted"><?php echo e($a->student->nim); ?> · <?php echo e($a->student->prodi); ?></small></td><td><?php echo e($a->program->title); ?></td><td><?php echo e($a->statusLabel()); ?></td><td><a class="btn btn-sm btn-outline-primary" href="<?php echo e(route('kampus.applications.show', $a)); ?>">Detail</a></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
<tr><td colspan="5" class="text-center text-muted py-4">Belum ada data pendaftar.</td></tr>
<?php endif; ?>
</tbody></table></div></div>
<div class="mt-3"><?php echo e($applications->links('pagination::bootstrap-5')); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/kampus/reports/index.blade.php ENDPATH**/ ?>