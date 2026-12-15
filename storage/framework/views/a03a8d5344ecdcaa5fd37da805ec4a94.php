
<?php ($me = auth()->user()->loadMissing('campus')); ?>
<div class="dropdown account-menu">
    <button class="account-toggle dropdown-toggle" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside"
            aria-expanded="false" aria-label="Menu akun">
        <?php echo $__env->make('partials.avatar', ['user' => $me, 'size' => 28], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <span class="d-none d-sm-inline ms-2"><?php echo e($me->name); ?></span>
    </button>

    <div class="dropdown-menu dropdown-menu-end account-card shadow-lg">
        <div class="account-card-header">
            <?php echo $__env->make('partials.avatar', ['user' => $me, 'size' => 72, 'ring' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <div class="fw-semibold fs-6 mt-2 text-white"><?php echo e($me->name); ?></div>
            <div class="small text-white-50 text-break"><?php echo e($me->email); ?></div>
            <div class="d-flex flex-wrap justify-content-center gap-1 mt-2">
                <span class="badge rounded-pill account-badge-role"><?php echo e($me->roleLabel()); ?></span>
                <?php if($me->campus): ?>
                    <span class="badge rounded-pill account-badge-campus"><?php echo e($me->campus->short_name ?? $me->campus->name); ?></span>
                <?php endif; ?>
            </div>
        </div>

        <ul class="list-unstyled account-card-body mb-0">
            <?php if($me->campus): ?>
                <li><i class="bi bi-building"></i><span><?php echo e($me->campus->name); ?></span></li>
            <?php endif; ?>
            <?php if($me->isMahasiswa()): ?>
                <li><i class="bi bi-person-vcard"></i><span>NIM <?php echo e($me->nim); ?></span></li>
                <li><i class="bi bi-mortarboard"></i><span><?php echo e($me->prodi); ?></span></li>
                <li>
                    <i class="bi bi-patch-check"></i>
                    <?php if($me->hasVerifiedEmail()): ?>
                        <span class="text-success fw-semibold">Akun terverifikasi</span>
                    <?php else: ?>
                        <span class="text-warning fw-semibold">Menunggu verifikasi kampus</span>
                    <?php endif; ?>
                </li>
            <?php elseif($me->isAdminKampus()): ?>
                <li><i class="bi bi-briefcase"></i><span><?php echo e($me->position ?: 'Jabatan belum diisi'); ?></span></li>
                <?php if($me->campus): ?>
                    <li><i class="bi bi-stopwatch"></i><span>Status kampus: <?php echo e($me->campus->statusLabel()); ?></span></li>
                <?php endif; ?>
            <?php endif; ?>
            <?php if($me->phone): ?>
                <li><i class="bi bi-whatsapp"></i><span><?php echo e($me->phone); ?></span></li>
            <?php endif; ?>
        </ul>

        <div class="account-card-footer">
            <a href="<?php echo e(route('profile.edit')); ?>" class="btn btn-outline-primary btn-sm flex-fill">
                <i class="bi bi-person-gear me-1"></i>Profil Saya
            </a>
            <form method="POST" action="<?php echo e(route('logout')); ?>" class="flex-fill"><?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                    <i class="bi bi-box-arrow-right me-1"></i>Keluar
                </button>
            </form>
        </div>
    </div>
</div>
<?php /**PATH D:\CELS\resources\views/partials/account-menu.blade.php ENDPATH**/ ?>