<?php $__env->startSection('title', 'Program'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h3 class="mb-0">Program PDLK</h3><small class="text-muted">Paket <?php echo e(auth()->user()->campus->effectivePlanLabel()); ?> · <?php echo e(auth()->user()->campus->hasPremiumAccess() ? 'Lowongan tanpa batas' : auth()->user()->campus->activePublishedProgramCount().'/3 lowongan aktif digunakan'); ?></small></div>
    <a href="<?php echo e(route('kampus.programs.create')); ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Posting Program</a>
</div>
<?php if(!auth()->user()->campus->hasPremiumAccess() && auth()->user()->campus->activePublishedProgramCount() >= 3): ?>
<div class="alert alert-warning">Batas 3 lowongan aktif pada Paket Gratis sudah tercapai. Tutup salah satu lowongan atau hubungi tim CELS untuk beralih ke Premium.</div>
<?php endif; ?>
<div class="btn-group mb-3">
    <?php $__currentLoopData = ['' => 'Semua', 'terbit' => 'Terbit', 'draf' => 'Draf']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('kampus.programs.index', array_filter(['posting' => $k]))); ?>"
           class="btn btn-sm <?php echo e($posting === $k ? 'btn-primary' : 'btn-outline-primary'); ?>"><?php echo e($v); ?> (<?php echo e($counts[$k]); ?>)</a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div class="card"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>Judul</th><th>Jenis</th><th>Deadline</th><th>Kuota</th><th>Pendaftar</th><th>Sasaran</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr data-href="<?php echo e(route('kampus.programs.show', $p)); ?>">
                <td><a href="<?php echo e(route('kampus.programs.show', $p)); ?>" class="fw-semibold"><?php echo e($p->title); ?></a></td>
                <td><?php echo e($p->typeLabel()); ?></td>
                <td><?php echo e($p->deadline->format('d/m/Y')); ?></td>
                <td><?php echo e($p->approved_count); ?>/<?php echo e($p->quota); ?></td>
                <td><?php echo e($p->applications_count); ?> <?php if($p->pending_count): ?><span class="badge text-bg-warning"><?php echo e($p->pending_count); ?> perlu ditinjau</span><?php endif; ?></td>
                <td class="small"><?php echo e($p->isOpenForAll() ? 'Semua kampus' : 'Kampus sendiri'); ?></td>
                <td><?php echo $__env->make('partials.program-status', ['program' => $p], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                <td class="text-end"><a href="<?php echo e(route('kampus.programs.edit', $p)); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="8" class="text-center text-muted py-4">Belum ada program. <a href="<?php echo e(route('kampus.programs.create')); ?>">Posting program pertama</a>.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div></div>
<div class="mt-3"><?php echo e($programs->links('pagination::bootstrap-5')); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/kampus/programs/index.blade.php ENDPATH**/ ?>