<?php $__env->startSection('title', 'Masuk'); ?>
<?php $__env->startSection('full-footer', true); ?>
<?php $__env->startSection('eyebrow', 'Masuk'); ?>
<?php $__env->startSection('heading', 'Masuk ke CELS'); ?>
<?php $__env->startSection('lead', 'Mahasiswa masuk dengan email kampus. Admin kampus masuk dengan email institusi yang didaftarkan.'); ?>

<?php $__env->startSection('form'); ?>
<form method="POST" action="<?php echo e(route('login')); ?>"><?php echo csrf_field(); ?>
    <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>"
               class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" autocomplete="email" required autofocus>
    </div>
    <div class="mb-3">
        <label class="form-label" for="password">Kata sandi</label>
        <input type="password" id="password" name="password" class="form-control" autocomplete="current-password" required>
    </div>
    <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" name="remember" id="remember">
        <label class="form-check-label" for="remember">Ingat saya di perangkat ini</label>
    </div>
    <button type="submit" class="btn btn-cels-cta w-100 py-2">Masuk</button>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('below'); ?>
    Belum punya akun? <a href="<?php echo e(route('register')); ?>">Daftar sebagai mahasiswa</a><br>
    Kampus Anda belum bergabung? <a href="<?php echo e(route('campus-registration.create')); ?>">Daftarkan kampus</a>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/auth/login.blade.php ENDPATH**/ ?>