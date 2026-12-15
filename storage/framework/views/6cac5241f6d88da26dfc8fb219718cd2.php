<?php $__env->startSection('title', $program->title); ?>
<?php $__env->startSection('content'); ?>
<a href="<?php echo e(route('mahasiswa.programs.index')); ?>" class="small">&larr; Semua program</a>
<div class="row g-4 mt-1">
    <div class="col-lg-8">
        <div class="card"><div class="card-body p-4">
            <span class="badge text-bg-primary"><?php echo e($program->typeLabel()); ?></span>
            <h3 class="mt-2"><?php echo e($program->title); ?></h3>
            <p class="text-muted mb-1"><?php echo e($program->campus->name); ?></p>
            <p class="small mb-3">Sasaran pendaftar: <b><?php echo e($program->isOpenForAll() ? 'terbuka untuk semua kampus' : 'hanya mahasiswa '.$program->campus->name); ?></b></p>
            <h6>Deskripsi</h6><p class="pre-line"><?php echo e($program->description); ?></p>
            <h6>Syarat</h6><p class="pre-line"><?php echo e($program->requirements); ?></p>
            <?php if($program->partner_info): ?><h6>Mitra</h6><p class="pre-line"><?php echo e($program->partner_info); ?></p><?php endif; ?>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card"><div class="card-body">
            <p class="mb-1"><i class="bi bi-calendar-event"></i> Deadline: <b><?php echo e($program->deadline->translatedFormat('d F Y')); ?></b></p>
            <p><i class="bi bi-people"></i> Kuota: <b><?php echo e($program->quota); ?></b> orang</p>
            <?php if($application): ?>
                <div class="alert alert-info mb-2">Kamu sudah mendaftar. Status: <?php echo $__env->make('partials.application-badge', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
                <a href="<?php echo e(route('mahasiswa.applications.show', $application)); ?>" class="btn btn-outline-primary w-100">Lihat pendaftaran</a>
            <?php elseif($program->canBeAppliedBy(auth()->user())): ?>
                <a href="<?php echo e(route('mahasiswa.applications.create', $program)); ?>" class="btn btn-primary w-100 btn-lg">Daftar</a>
            <?php elseif(! $program->isOpenTo(auth()->user())): ?>
                <button class="btn btn-secondary w-100" disabled>Khusus mahasiswa <?php echo e($program->campus->short_name ?? $program->campus->name); ?></button>
                <p class="small text-muted mt-2 mb-0">Program ini hanya menerima pendaftar dari kampus penyelenggara.</p>
            <?php else: ?>
                <button class="btn btn-secondary w-100" disabled>Pendaftaran ditutup</button>
            <?php endif; ?>
        </div></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/mahasiswa/programs/show.blade.php ENDPATH**/ ?>