<?php $__env->startSection('body-class', 'page-auth'); ?>

<?php $__env->startSection('page'); ?>
<section class="auth-hero">
    <div class="container text-center">
        <span class="hero-tagline"><?php echo $__env->yieldContent('eyebrow', config('cels.tagline')); ?></span>
        <h1 class="auth-title"><?php echo $__env->yieldContent('heading'); ?></h1>
        <?php if (! empty(trim($__env->yieldContent('lead')))): ?>
            <p class="auth-lead"><?php echo $__env->yieldContent('lead'); ?></p>
        <?php endif; ?>
    </div>
</section>

<div class="container auth-body">
    <div class="auth-card mx-auto" style="max-width: <?php echo $__env->yieldContent('width', '460px'); ?>">
        <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->yieldContent('form'); ?>
    </div>
    <?php if (! empty(trim($__env->yieldContent('below')))): ?>
        <div class="auth-below mx-auto text-center" style="max-width: <?php echo $__env->yieldContent('width', '460px'); ?>"><?php echo $__env->yieldContent('below'); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/layouts/auth.blade.php ENDPATH**/ ?>