<?php $__env->startSection('title', 'Status Pendaftaran'); ?>
<?php $__env->startSection('content'); ?>
<div class="row justify-content-center"><div class="col-lg-8">
    <a href="<?php echo e(route('mahasiswa.applications.index')); ?>" class="small">&larr; Pendaftaran saya</a>
    <div class="card mt-2"><div class="card-body p-4">
        <div class="d-flex justify-content-between">
            <div>
                <h4 class="mb-0"><?php echo e($application->program->title); ?></h4>
                <small class="text-muted"><?php echo e($application->program->campus->name); ?> · <?php echo e($application->program->typeLabel()); ?></small>
            </div>
            <?php echo $__env->make('partials.application-badge', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>

        <?php echo $__env->make('partials.application-timeline', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <p class="small text-muted text-center">Terakhir diperbarui <?php echo e(($application->status_changed_at ?? $application->updated_at)->translatedFormat('d F Y H:i')); ?>. Kamu akan menerima email setiap status berubah.</p>

        <?php if($application->admin_note): ?>
            <div class="alert alert-light border"><b>Catatan dari kampus:</b><br><span class="pre-line"><?php echo e($application->admin_note); ?></span></div>
        <?php endif; ?>

        <?php if($application->status === 'disetujui'): ?>
            <div class="alert alert-success">
                <i class="bi bi-journal-text"></i> Selamat, kamu diterima! Fitur <b>logbook kegiatan</b> akan tersedia pada tahap berikutnya.
            </div>
        <?php endif; ?>
    </div></div>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/mahasiswa/applications/show.blade.php ENDPATH**/ ?>