<?php $__env->startSection('title', 'Menunggu Verifikasi'); ?>
<?php $__env->startSection('eyebrow', 'Status akun'); ?>
<?php $__env->startSection('heading', 'Menunggu verifikasi kampus'); ?>
<?php $__env->startSection('lead'); ?>
    Akun Anda sudah terdaftar. Admin kampus <b><?php echo e($user->campus?->name ?? '-'); ?></b> perlu memeriksa data Anda
    sebelum Anda bisa melihat dan mendaftar program PDLK.
<?php $__env->stopSection(); ?>
<?php $__env->startSection('width', '560px'); ?>

<?php $__env->startSection('form'); ?>
<div class="form-section">Data yang Anda kirim</div>
<dl class="row mb-4">
    <dt class="col-4 text-muted fw-normal">Nama</dt><dd class="col-8"><?php echo e($user->name); ?></dd>
    <dt class="col-4 text-muted fw-normal">NIM</dt><dd class="col-8"><?php echo e($user->nim); ?></dd>
    <dt class="col-4 text-muted fw-normal">Prodi</dt><dd class="col-8"><?php echo e($user->prodi); ?></dd>
    <dt class="col-4 text-muted fw-normal">Kampus</dt><dd class="col-8"><?php echo e($user->campus?->name ?? '-'); ?></dd>
    <dt class="col-4 text-muted fw-normal">Email</dt><dd class="col-8 text-break"><?php echo e($user->email); ?></dd>
</dl>
<p class="small text-muted">
    Halaman ini terbuka otomatis setelah akun diverifikasi. Jika sudah lebih dari dua hari kerja,
    hubungi unit kemahasiswaan atau PDLK kampus Anda.
</p>
<a href="<?php echo e(route('verification.notice')); ?>" class="btn btn-outline-primary w-100">Cek status</a>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/auth/verify-email.blade.php ENDPATH**/ ?>