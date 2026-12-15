<?php $__env->startSection('title', 'Dashboard Kampus'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0"><?php echo e($campus->name); ?></h3>
        <span class="badge-cels-secondary">Paket <?php echo e($campus->effectivePlanLabel()); ?></span>
        <?php if($campus->status === 'uji_coba' && $campus->hasPremiumAccess() && $campus->trial_ends_at): ?>
            <small class="text-muted d-block">Masa uji coba Premium sampai <?php echo e($campus->trial_ends_at->translatedFormat('d F Y')); ?>. Setelah itu akun tetap dapat menggunakan Paket Gratis.</small>
        <?php endif; ?>
        <?php if($campus->status === 'uji_coba' && $campus->trial_ends_at): ?>
            <small class="text-muted">berakhir <?php echo e($campus->trial_ends_at->translatedFormat('d F Y')); ?> (<?php echo e((int) now()->startOfDay()->diffInDays($campus->trial_ends_at)); ?> hari lagi)</small>
        <?php endif; ?>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="<?php echo e(route('kampus.programs.index')); ?>" class="btn btn-outline-primary btn-sm">Kelola Lowongan</a>
    <?php if($hasPremium): ?> <a href="<?php echo e(route('kampus.reports.index')); ?>" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel me-1"></i> Rekap & Ekspor Excel</a> <?php else: ?> <a href="<?php echo e(route('kampus.billing.index')); ?>" class="btn btn-outline-success btn-sm">Lihat fitur Premium</a><span class="small text-muted align-self-center">Paket Gratis: maksimal 3 lowongan aktif.</span> <?php endif; ?>
</div>
<?php if($hasPremium): ?>
<div class="row g-3 mb-4">
    <?php $__currentLoopData = [
        ['Total program', $premiumStats['programCount'], 'briefcase', route('kampus.programs.index')],
        ['Program dibuka', $premiumStats['openCount'], 'door-open', route('kampus.programs.index')],
        ['Pendaftar baru', $premiumStats['newCount'], 'inbox', null],
        ['Disetujui', $premiumStats['approvedCount'], 'check2-circle', null],
        ['Mahasiswa terverifikasi', $premiumStats['verifiedCount'], 'person-check', route('kampus.students.index', ['filter' => 'sudah'])],
        ['Mahasiswa belum terverifikasi', $premiumStats['unverifiedCount'], 'person-exclamation', route('kampus.students.index', ['filter' => 'belum'])],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $icon, $link]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-6 col-lg">
            <div class="card stat-card h-100"><div class="card-body">
                <i class="bi bi-<?php echo e($icon); ?> text-primary fs-4"></i>
                <div class="display-6"><?php echo e($value); ?></div>
                <div class="small text-muted"><?php if($link): ?><a href="<?php echo e($link); ?>" class="stretched-link text-reset"><?php echo e($label); ?></a><?php else: ?><?php echo e($label); ?><?php endif; ?></div>
            </div></div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php else: ?>
<div class="alert alert-light border mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div><strong>Anda menggunakan Paket Gratis.</strong><br><span class="small text-muted">Kelola hingga 3 lowongan aktif, terima pendaftaran, periksa dokumen, dan umumkan hasil seleksi. Direktori/verifikasi mahasiswa, impor massal, rekap, ekspor, dan statistik tersedia di Paket Premium.</span></div>
        <a href="<?php echo e(route('kampus.billing.index')); ?>" class="btn btn-outline-success btn-sm">Bandingkan Paket</a>
    </div>
</div>
<?php endif; ?>

<div class="card"><div class="card-body">
    <h5>Pendaftaran terbaru</h5>
    <div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Mahasiswa</th><th>Program</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
        <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $latest; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr data-href="<?php echo e(route('kampus.applications.show', $a)); ?>">
                <td><?php echo e($a->student->name); ?><br><small class="text-muted"><?php echo e($a->student->nim); ?> · <?php echo e($a->student->prodi); ?></small></td>
                <td><?php echo e($a->program->title); ?></td>
                <td><?php echo e($a->created_at->format('d/m/Y')); ?></td>
                <td><?php echo $__env->make('partials.application-badge', ['application' => $a], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                <td><a href="<?php echo e(route('kampus.applications.show', $a)); ?>" class="btn btn-sm btn-outline-primary">Periksa</a></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="text-muted text-center py-3">Belum ada pendaftaran.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div></div>
<?php echo $__env->make('partials.recent-notifications', ['items' => $latestNotifications], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/kampus/dashboard.blade.php ENDPATH**/ ?>