<?php $__env->startSection('title', 'Detail Pendaftar'); ?>
<?php $__env->startSection('content'); ?>
<a href="<?php echo e(route('kampus.programs.show', $application->program)); ?>" class="small">&larr; <?php echo e($application->program->title); ?></a>
<div class="row g-4 mt-1">
    <div class="col-lg-7">
        <div class="card"><div class="card-body">
            <div class="d-flex justify-content-between">
                <h4><?php echo e($application->student->name); ?></h4>
                <?php echo $__env->make('partials.application-badge', ['application' => $application], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            <table class="table table-borderless">
                <tr><th width="35%">NIM</th><td><?php echo e($application->student->nim); ?></td></tr>
                <tr><th>Program studi</th><td><?php echo e($application->student->prodi); ?></td></tr>
                <tr><th>Email</th><td><?php echo e($application->student->email); ?></td></tr>
                <tr><th>Tanggal daftar</th><td><?php echo e($application->created_at->translatedFormat('d F Y H:i')); ?></td></tr>
                <tr><th>CV</th><td><a href="<?php echo e(route('kampus.applications.download', [$application, 'cv'])); ?>" target="_blank"><i class="bi bi-file-earmark-pdf"></i> Lihat CV</a></td></tr>
                <tr><th>Dokumen lain</th><td>
                    <?php if($application->document_path): ?>
                        <a href="<?php echo e(route('kampus.applications.download', [$application, 'dokumen'])); ?>" target="_blank"><i class="bi bi-paperclip"></i> Lihat dokumen</a>
                    <?php else: ?> - <?php endif; ?>
                </td></tr>
            </table>
            <h6>Motivasi</h6>
            <p class="pre-line"><?php echo e($application->motivation ?: '-'); ?></p>
        </div></div>
    </div>
    <div class="col-lg-5">
        <div class="card"><div class="card-body">
            <h5>Keputusan</h5>
            <?php echo $__env->make('partials.application-timeline', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <form method="POST" action="<?php echo e(route('kampus.applications.status', $application)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <div class="mb-2">
                    <?php $__currentLoopData = ['diproses' => 'Diproses', 'disetujui' => 'Setujui', 'ditolak' => 'Tolak']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="s-<?php echo e($k); ?>" value="<?php echo e($k); ?>" <?php if($application->status === $k): echo 'checked'; endif; ?>>
                            <label class="form-check-label" for="s-<?php echo e($k); ?>"><?php echo e($v); ?></label>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <textarea name="admin_note" rows="3" class="form-control mb-2" placeholder="Catatan untuk mahasiswa (wajib jika ditolak)"><?php echo e(old('admin_note', $application->admin_note)); ?></textarea>
                <button class="btn btn-primary w-100">Simpan & kirim notifikasi email</button>
            </form>
        </div></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/kampus/applications/show.blade.php ENDPATH**/ ?>