<?php $__env->startSection('title', 'Detail Pengajuan'); ?>
<?php $__env->startSection('content'); ?>
<a href="<?php echo e(route('admin.registrations.index')); ?>" class="small">&larr; Kembali</a>
<h3 class="mt-2"><?php echo e($registration->campus->name); ?></h3>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card"><div class="card-body">
            <table class="table table-borderless mb-0">
                <tr><th width="35%">Status</th><td><?php echo e($registration->statusLabel()); ?></td></tr>
                <tr><th>Kampus</th><td><?php echo e($registration->campus->name); ?> (<?php echo e($registration->campus->type); ?><?php echo e($registration->campus->city ? ', '.$registration->campus->city : ''); ?>)
                    <?php if (! ($registration->campus->is_listed)): ?><br><span class="badge text-bg-warning">Tidak ada di daftar PTN — periksa keabsahan kampus</span><?php endif; ?></td></tr>
                <tr><th>Nama PIC</th><td><?php echo e($registration->pic_name); ?></td></tr>
                <tr><th>Jabatan</th><td><?php echo e($registration->pic_position); ?></td></tr>
                <tr><th>Telepon</th><td><?php echo e($registration->pic_phone); ?></td></tr>
                <tr><th>Email institusi</th><td><?php echo e($registration->institution_email); ?></td></tr>
                <tr><th>Dokumen</th><td><a href="<?php echo e(route('admin.registrations.document', $registration)); ?>" target="_blank"><i class="bi bi-file-earmark-pdf"></i> Lihat surat tugas</a></td></tr>
                <tr><th>Diajukan</th><td><?php echo e($registration->created_at->translatedFormat('d F Y H:i')); ?></td></tr>
                <?php if($registration->reviewed_at): ?>
                    <tr><th>Diperiksa</th><td><?php echo e($registration->reviewed_at->translatedFormat('d F Y H:i')); ?> oleh <?php echo e($registration->reviewer?->name ?? '-'); ?></td></tr>
                    <tr><th>Catatan</th><td><?php echo e($registration->admin_note ?: '-'); ?></td></tr>
                <?php endif; ?>
            </table>
        </div></div>
    </div>
    <?php if($registration->status === 'menunggu'): ?>
    <div class="col-lg-5">
        <div class="card mb-3"><div class="card-body">
            <h5 class="text-success">Setujui</h5>
            <p class="small text-muted">Kampus masuk masa uji coba <?php echo e(\App\Models\Campus::TRIAL_DAYS); ?> hari, lalu ditawari langganan.</p>
            <form method="POST" action="<?php echo e(route('admin.registrations.approve', $registration)); ?>"><?php echo csrf_field(); ?>
                <textarea name="admin_note" class="form-control mb-2" rows="2" placeholder="Catatan (opsional)"></textarea>
                <button class="btn btn-success w-100">Setujui</button>
            </form>
        </div></div>
        <div class="card"><div class="card-body">
            <h5 class="text-danger">Tolak</h5>
            <form method="POST" action="<?php echo e(route('admin.registrations.reject', $registration)); ?>"><?php echo csrf_field(); ?>
                <textarea name="admin_note" class="form-control mb-2" rows="3" placeholder="Alasan penolakan (wajib)" required></textarea>
                <button class="btn btn-outline-danger w-100">Tolak</button>
            </form>
        </div></div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/admin/registrations/show.blade.php ENDPATH**/ ?>