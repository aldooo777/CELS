<?php $__env->startSection('title', $program->title); ?>
<?php $__env->startSection('content'); ?>
<a href="<?php echo e(route('kampus.programs.index')); ?>" class="small">&larr; Semua program</a>
<div class="d-flex justify-content-between align-items-start mt-2 mb-3">
    <div>
        <h3 class="mb-1"><?php echo e($program->title); ?></h3>
        <span class="badge text-bg-light border"><?php echo e($program->typeLabel()); ?></span>
        <?php echo $__env->make('partials.program-status', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <span class="text-muted small ms-2">Deadline <?php echo e($program->deadline->translatedFormat('d F Y')); ?> · Disetujui <?php echo e($approvedCount); ?>/<?php echo e($program->quota); ?></span>
    </div>
    <a href="<?php echo e(route('kampus.programs.edit', $program)); ?>" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i> Ubah</a>
</div>

<?php if (! ($program->isPublished())): ?>
    <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span>Program ini masih <b>draf</b> dan belum terlihat oleh mahasiswa.</span>
        <form method="POST" action="<?php echo e(route('kampus.programs.publish', $program)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
            <button class="btn btn-sm btn-primary">Posting sekarang</button>
        </form>
    </div>
<?php else: ?>
    <p class="small text-muted">Diposting <?php echo e($program->published_at->translatedFormat('d F Y, H:i')); ?> · Sasaran: <?php echo e($program->audienceLabel()); ?></p>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card"><div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="mb-0">Pendaftar</h5>
                <div class="btn-group btn-group-sm status-filter">
                    <a href="<?php echo e(route('kampus.programs.show', $program)); ?>" class="btn btn-outline-primary <?php if(!$status): ?> active <?php endif; ?>">Semua</a>
                    <?php $__currentLoopData = \App\Models\Application::STATUS_LABELS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('kampus.programs.show', [$program, 'status' => $k])); ?>"
                           class="btn btn-outline-<?php echo e(\App\Models\Application::STATUS_COLORS[$k]); ?> <?php if($status === $k): ?> active <?php endif; ?>"><?php echo e($v); ?></a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Nama</th><th>NIM / Prodi</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr data-href="<?php echo e(route('kampus.applications.show', $a)); ?>">
                        <td><?php echo e($a->student->name); ?></td>
                        <td><?php echo e($a->student->nim); ?><br><small class="text-muted"><?php echo e($a->student->prodi); ?><?php if($a->student->campus_id !== $program->campus_id): ?> · <?php echo e($a->student->campus->short_name ?? $a->student->campus->name); ?><?php endif; ?></small></td>
                        <td><?php echo e($a->created_at->format('d/m/Y')); ?></td>
                        <td><?php echo $__env->make('partials.application-badge', ['application' => $a], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                        <td><a href="<?php echo e(route('kampus.applications.show', $a)); ?>" class="btn btn-sm btn-outline-primary">Periksa</a></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada pendaftar.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
            </div>
            <div class="mt-2"><?php echo e($applications->links('pagination::bootstrap-5')); ?></div>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card"><div class="card-body small">
            <h6>Deskripsi</h6><p class="pre-line"><?php echo e($program->description); ?></p>
            <h6>Syarat</h6><p class="pre-line"><?php echo e($program->requirements); ?></p>
            <?php if($program->partner_info): ?><h6>Mitra</h6><p class="pre-line mb-0"><?php echo e($program->partner_info); ?></p><?php endif; ?>
        </div></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/kampus/programs/show.blade.php ENDPATH**/ ?>