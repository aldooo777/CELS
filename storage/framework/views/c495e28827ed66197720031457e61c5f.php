<?php $__env->startSection('title', 'Mahasiswa'); ?>
<?php $__env->startSection('content'); ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
    <h3 class="mb-0">Mahasiswa <?php echo e(auth()->user()->campus->name); ?></h3>
    <a href="<?php echo e(route('kampus.students.import')); ?>" class="btn btn-primary">
        <i class="bi bi-file-earmark-excel me-1"></i> Impor dari Excel
    </a>
</div>
<p class="text-muted">Verifikasi manual untuk mahasiswa yang belum bisa memverifikasi lewat email.</p>
<form class="row g-2 mb-3">
    <div class="col-md-3">
        <select name="filter" class="form-select" onchange="this.form.submit()">
            <option value="belum" <?php if($filter === 'belum'): echo 'selected'; endif; ?>>Belum terverifikasi</option>
            <option value="sudah" <?php if($filter === 'sudah'): echo 'selected'; endif; ?>>Sudah terverifikasi</option>
            <option value="semua" <?php if($filter === 'semua'): echo 'selected'; endif; ?>>Semua</option>
        </select>
    </div>
    <div class="col-md-7"><input name="q" value="<?php echo e($search); ?>" class="form-control" placeholder="Cari nama atau NIM"></div>
    <div class="col-md-2"><button class="btn btn-outline-primary w-100">Cari</button></div>
</form>
<div class="card"><div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead class="table-light"><tr><th>Nama</th><th>NIM</th><th>Prodi</th><th>Email</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($s->name); ?></td><td><?php echo e($s->nim); ?></td><td><?php echo e($s->prodi); ?></td><td><?php echo e($s->email); ?></td>
                <td>
                    <?php if($s->email_verified_at): ?>
                        <span class="badge text-bg-success">Terverifikasi</span>
                        <?php if($s->verified_by_campus_at): ?><small class="text-muted d-block">oleh kampus</small><?php endif; ?>
                    <?php else: ?>
                        <span class="badge text-bg-secondary">Belum</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if (! ($s->email_verified_at)): ?>
                        <form method="POST" action="<?php echo e(route('kampus.students.verify', $s)); ?>"><?php echo csrf_field(); ?>
                            <button class="btn btn-sm btn-success">Verifikasi</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada mahasiswa.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div></div>
<div class="mt-3"><?php echo e($students->links('pagination::bootstrap-5')); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/kampus/students/index.blade.php ENDPATH**/ ?>