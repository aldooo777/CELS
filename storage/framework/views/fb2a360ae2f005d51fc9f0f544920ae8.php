<?php $__env->startSection('title', 'Kampus & Langganan'); ?>
<?php $__env->startSection('content'); ?>
<h3 class="mb-3">Kampus & Langganan</h3>
<form class="row g-2 mb-3">
    <div class="col-md-4">
        <select name="status" class="form-select" onchange="this.form.submit()">
            <?php $__currentLoopData = ['bergabung' => 'Sudah bergabung', 'uji_coba' => 'Masa uji coba', 'berlangganan' => 'Berlangganan', 'gratis' => 'Paket Gratis', 'nonaktif' => 'Nonaktif', 'menunggu' => 'Menunggu verifikasi', 'belum_terdaftar' => 'Belum terdaftar', 'semua' => 'Semua']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($k); ?>" <?php if($status === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-6"><input name="q" value="<?php echo e($search); ?>" class="form-control" placeholder="Cari nama kampus"></div>
    <div class="col-md-2"><button class="btn btn-outline-primary w-100">Cari</button></div>
</form>
<div class="card"><div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead class="table-light"><tr><th>Kampus</th><th>Status</th><th>Program</th><th>Mahasiswa</th><th>Paket</th><th style="min-width:460px">Ubah status langganan</th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $campuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($c->name); ?><br><small class="text-muted"><?php echo e($c->city); ?></small></td>
                <td>
                    <span class="badge text-bg-<?php echo e($c->isActive() ? 'success' : 'secondary'); ?>"><?php echo e($c->statusLabel()); ?></span>
                    <?php if($c->status === 'uji_coba' && $c->trial_ends_at): ?><br><small class="text-muted">s.d. <?php echo e($c->trial_ends_at->format('d/m/Y')); ?></small><?php endif; ?>
                    <?php if($c->status === 'berlangganan' && $c->subscription_ends_at): ?><br><small class="text-muted">s.d. <?php echo e($c->subscription_ends_at->format('d/m/Y')); ?></small><?php endif; ?>
                </td>
                <td><?php echo e($c->programs_count); ?></td>
                <td><?php echo e($c->students_count); ?></td>
                <td><?php echo e($c->effectivePlanLabel()); ?></td>
                <td>
                    <?php if(in_array($c->status, ['uji_coba', 'berlangganan', 'gratis', 'nonaktif'])): ?>
                    <form method="POST" action="<?php echo e(route('admin.campuses.subscription', $c)); ?>" class="row g-1"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <div class="col-4"><select name="status" class="form-select form-select-sm">
                            <?php $__currentLoopData = ['uji_coba' => 'Uji coba', 'gratis' => 'Paket Gratis', 'berlangganan' => 'Premium aktif', 'nonaktif' => 'Nonaktif']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($k); ?>" <?php if($c->status === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select></div>
                        <div class="col-3"><input type="date" name="trial_ends_at" value="<?php echo e($c->trial_ends_at?->format('Y-m-d')); ?>" class="form-control form-control-sm" title="Akhir uji coba"></div>
                        <input type="hidden" name="subscription_plan" value="premium">
                        <div class="col-3"><input type="date" name="subscription_ends_at" value="<?php echo e($c->subscription_ends_at?->format('Y-m-d')); ?>" class="form-control form-control-sm" title="Akhir langganan"></div>
                        <div class="col-2"><button class="btn btn-sm btn-primary w-100">Simpan</button></div>
                    </form>
                    <?php else: ?>
                        <span class="text-muted small">—</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada kampus.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div></div>
<div class="mt-3"><?php echo e($campuses->links('pagination::bootstrap-5')); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/admin/campuses/index.blade.php ENDPATH**/ ?>