<?php $__env->startSection('title', 'Registrasi Mahasiswa'); ?>
<?php $__env->startSection('full-footer', true); ?>
<?php $__env->startSection('eyebrow', 'Pendaftaran mahasiswa'); ?>
<?php $__env->startSection('heading', 'Buat akun mahasiswa'); ?>
<?php $__env->startSection('lead', 'Gratis. Gunakan email kampus berakhiran .ac.id. Akun aktif setelah diverifikasi admin kampus Anda.'); ?>
<?php $__env->startSection('width', '760px'); ?>

<?php $__env->startSection('form'); ?>
<?php if($campuses->isEmpty()): ?>
    <div class="alert alert-warning">
        Belum ada kampus yang bergabung di CELS. Minta unit kemahasiswaan kampusmu untuk
        <a href="<?php echo e(route('campus-registration.create')); ?>">mendaftarkan kampus</a>.
    </div>
<?php endif; ?>


<form method="POST" action="<?php echo e(route('register')); ?>" data-step-form><?php echo csrf_field(); ?>
    <div class="form-section">Data diri</div>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="name">Nama lengkap</label>
            <input id="name" name="name" value="<?php echo e(old('name')); ?>" class="form-control" maxlength="255"
                   data-rule="person-name" autocomplete="name" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="nim">NIM</label>
            <input id="nim" name="nim" value="<?php echo e(old('nim')); ?>" class="form-control" maxlength="30" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="campus_id">Kampus</label>
            <select id="campus_id" name="campus_id" class="form-select" required>
                <option value="">— Pilih kampus —</option>
                <?php $__currentLoopData = $campuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c->id); ?>" <?php if(old('campus_id') == $c->id): echo 'selected'; endif; ?>><?php echo e($c->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <div class="form-text">Hanya kampus yang sudah bergabung di CELS.</div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="prodi">Program studi</label>
            <input id="prodi" name="prodi" value="<?php echo e(old('prodi')); ?>" class="form-control" maxlength="255"
                   data-rule="starts-letter" required>
        </div>
    </div>

    <div class="form-section">Akun</div>
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label" for="email">Email kampus</label>
            <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" class="form-control"
                   placeholder="nama@students.kampus.ac.id" data-rule="email-acid" autocomplete="email" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="password">Kata sandi</label>
            <input type="password" id="password" name="password" class="form-control" minlength="8"
                   autocomplete="new-password" required>
            <div class="form-text">Minimal 8 karakter.</div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="password_confirmation">Ulangi kata sandi</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
                   data-match="password" autocomplete="new-password" required>
        </div>
    </div>
    <button type="submit" class="btn btn-cels-cta w-100 py-2 mt-4" <?php if($campuses->isEmpty()): echo 'disabled'; endif; ?>>Daftar</button>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('below'); ?>
    Sudah punya akun? <a href="<?php echo e(route('login')); ?>">Masuk</a>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/auth/register.blade.php ENDPATH**/ ?>