<?php $__env->startSection('title', 'Program'); ?>
<?php $__env->startSection('content'); ?>
<?php ($me = auth()->user()); ?>
<h3>Program PDLK</h3>
<p class="text-muted">Program dari kampusmu dan kampus lain yang bergabung di CELS.</p>
<form class="row g-2 my-3">
    <div class="col-md-3">
        <select name="kampus" class="form-select" onchange="this.form.submit()">
            <option value="semua" <?php if($scope === 'semua'): echo 'selected'; endif; ?>>Semua kampus</option>
            <option value="saya" <?php if($scope === 'saya'): echo 'selected'; endif; ?>>Kampus saya (<?php echo e($me->campus->short_name ?? $me->campus->name); ?>)</option>
            <option value="bisa" <?php if($scope === 'bisa'): echo 'selected'; endif; ?>>Yang bisa saya daftar</option>
            <optgroup label="Kampus tertentu">
                <?php $__currentLoopData = $campuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c->id); ?>" <?php if($scope === (string) $c->id): echo 'selected'; endif; ?>><?php echo e($c->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </optgroup>
        </select>
    </div>
    <div class="col-md-3">
        <select name="type" class="form-select" onchange="this.form.submit()">
            <option value="">Semua jenis</option>
            <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if($type === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-4"><input name="q" value="<?php echo e($search); ?>" class="form-control" placeholder="Cari judul program"></div>
    <div class="col-md-2"><button class="btn btn-outline-primary w-100">Cari</button></div>
</form>
<div class="row g-3">
    <?php $__empty_1 = true; $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php ($own = $p->campus_id === $me->campus_id); ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100"><div class="card-body d-flex flex-column">
                <div class="d-flex flex-wrap gap-1">
                    <span class="badge text-bg-primary"><?php echo e($p->typeLabel()); ?></span>
                    <?php if(in_array($p->id, $appliedIds)): ?>
                        <span class="badge text-bg-success">Sudah daftar</span>
                    <?php elseif(! $own && ! $p->isOpenForAll()): ?>
                        <span class="badge text-bg-secondary">Khusus mahasiswa <?php echo e($p->campus->short_name ?? $p->campus->name); ?></span>
                    <?php elseif(! $own): ?>
                        <span class="badge text-bg-info">Terbuka untuk semua kampus</span>
                    <?php endif; ?>
                </div>
                <h5 class="mt-2 mb-1"><?php echo e($p->title); ?></h5>
                <div class="small text-muted mb-2"><?php echo e($p->campus->name); ?><?php if($own): ?> · kampus saya <?php endif; ?></div>
                <p class="small text-muted flex-grow-1"><?php echo e(\Illuminate\Support\Str::limit($p->description, 120)); ?></p>
                <div class="small mb-2">Deadline <?php echo e($p->deadline->translatedFormat('d M Y')); ?> · Kuota <?php echo e($p->quota); ?></div>
                <a href="<?php echo e(route('mahasiswa.programs.show', $p)); ?>" class="btn btn-outline-primary btn-sm">Lihat detail</a>
            </div></div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12"><div class="alert alert-light border">Belum ada program yang sesuai dengan filter ini.</div></div>
    <?php endif; ?>
</div>
<div class="mt-3"><?php echo e($programs->links('pagination::bootstrap-5')); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/mahasiswa/programs/index.blade.php ENDPATH**/ ?>