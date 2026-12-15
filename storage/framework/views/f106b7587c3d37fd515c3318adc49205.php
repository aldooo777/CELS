<?php $__env->startSection('title', 'Status Kampus'); ?>
<?php $__env->startSection('eyebrow', 'Status kampus'); ?>
<?php $__env->startSection('width', '560px'); ?>

<?php if($registration?->status === 'menunggu'): ?>
    <?php $__env->startSection('heading', 'Pengajuan sedang diperiksa'); ?>
    <?php $__env->startSection('lead'); ?>
        Tim CELS sedang memeriksa data dan dokumen <b><?php echo e($campus->name); ?></b>.
        Anda akan menerima email setelah pengajuan disetujui atau ditolak.
    <?php $__env->stopSection(); ?>
<?php elseif($registration?->status === 'ditolak'): ?>
    <?php $__env->startSection('heading', 'Pengajuan ditolak'); ?>
    <?php $__env->startSection('lead', 'Pengajuan kampus Anda belum bisa kami setujui. Lihat alasannya di bawah.'); ?>
<?php else: ?>
    <?php $__env->startSection('heading', 'Akses kampus tidak aktif'); ?>
    <?php $__env->startSection('lead', 'Masa uji coba atau langganan kampus Anda telah berakhir.'); ?>
<?php endif; ?>

<?php $__env->startSection('form'); ?>
<div class="form-section">Ringkasan</div>
<dl class="row mb-4">
    <dt class="col-4 text-muted fw-normal">Kampus</dt><dd class="col-8"><?php echo e($campus?->name ?? '-'); ?></dd>
    <?php if($registration): ?>
        <dt class="col-4 text-muted fw-normal">Status</dt><dd class="col-8"><?php echo e($registration->statusLabel()); ?></dd>
        <dt class="col-4 text-muted fw-normal">Dikirim</dt><dd class="col-8"><?php echo e($registration->created_at->translatedFormat('d F Y, H:i')); ?> WIB</dd>
        <?php if($registration->status === 'ditolak'): ?>
            <dt class="col-4 text-muted fw-normal">Alasan</dt><dd class="col-8"><?php echo e($registration->admin_note ?: '-'); ?></dd>
        <?php endif; ?>
    <?php endif; ?>
</dl>
<p class="small text-muted mb-0">
    Pertanyaan seputar pengajuan atau langganan: <a href="mailto:<?php echo e(config('cels.contact.email')); ?>"><?php echo e(config('cels.contact.email')); ?></a>
    atau WhatsApp <?php echo e(config('cels.contact.whatsapp')); ?>.
</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/campus-registration/status.blade.php ENDPATH**/ ?>