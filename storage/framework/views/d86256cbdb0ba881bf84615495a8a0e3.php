<?php $__env->startSection('title', 'Posting Program'); ?>
<?php $__env->startSection('content'); ?>
<div class="row justify-content-center"><div class="col-lg-9">
    <a href="<?php echo e(route('kampus.programs.index')); ?>" class="small">&larr; Kembali</a>
    <div class="card mt-2"><div class="card-body p-4">
        <h4>Posting Program Baru</h4>
        <form method="POST" action="<?php echo e(route('kampus.programs.store')); ?>"><?php echo csrf_field(); ?>
            <?php echo $__env->make('kampus.programs._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <div class="d-flex flex-wrap gap-2 justify-content-end mt-4">
                <button name="action" value="draft" class="btn btn-outline-secondary">Simpan sebagai draf</button>
                <button name="action" value="publish" class="btn btn-primary">Posting sekarang</button>
            </div>
            <p class="small text-muted text-end mt-2 mb-0">Draf hanya terlihat oleh admin kampus dan bisa diposting kapan saja.</p>
        </form>
    </div></div>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/kampus/programs/create.blade.php ENDPATH**/ ?>