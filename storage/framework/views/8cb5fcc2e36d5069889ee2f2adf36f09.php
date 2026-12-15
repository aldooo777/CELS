<?php $__env->startSection('title', 'Dashboard Mahasiswa'); ?>
<?php $__env->startSection('content'); ?>
<h3>Halo, <?php echo e($user->name); ?></h3>
<p class="text-muted"><?php echo e($user->nim); ?> · <?php echo e($user->prodi); ?> · <?php echo e($user->campus->name); ?></p>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card"><div class="card-body">
            <div class="d-flex justify-content-between"><h5>Program terbaru dari kampusmu</h5><a href="<?php echo e(route('mahasiswa.programs.index')); ?>" class="small">Lihat semua</a></div>
            <?php $__empty_1 = true; $__currentLoopData = $newPrograms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a href="<?php echo e(route('mahasiswa.programs.show', $p)); ?>" class="d-block border rounded p-3 mb-2 text-reset text-decoration-none">
                    <span class="badge text-bg-primary"><?php echo e($p->typeLabel()); ?></span>
                    <div class="fw-semibold mt-1"><?php echo e($p->title); ?></div>
                    <small class="text-muted"><?php echo e($p->campus->short_name ?? $p->campus->name); ?> · Deadline <?php echo e($p->deadline->translatedFormat('d F Y')); ?> · Kuota <?php echo e($p->quota); ?></small>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-muted mb-0">Belum ada program yang dibuka.</p>
            <?php endif; ?>
        </div></div>
    </div>
    <div class="col-lg-5">
        <div class="card"><div class="card-body">
            <div class="d-flex justify-content-between"><h5>Pendaftaran saya</h5><a href="<?php echo e(route('mahasiswa.applications.index')); ?>" class="small">Lihat semua</a></div>
            <?php $__empty_1 = true; $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="d-flex justify-content-between border-bottom py-2">
                    <a href="<?php echo e(route('mahasiswa.applications.show', $a)); ?>"><?php echo e($a->program->title); ?></a>
                    <?php echo $__env->make('partials.application-badge', ['application' => $a], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-muted mb-0">Kamu belum mendaftar program apa pun.</p>
            <?php endif; ?>
        </div></div>
    </div>
</div>
<?php echo $__env->make('partials.recent-notifications', ['items' => $latestNotifications], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/mahasiswa/dashboard.blade.php ENDPATH**/ ?>