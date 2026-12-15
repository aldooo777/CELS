<?php
    $s = $application->status;
    $steps = [
        ['label' => 'Diajukan', 'done' => true, 'icon' => 'send'],
        ['label' => 'Diproses', 'done' => in_array($s, ['diproses','disetujui','ditolak']), 'icon' => 'hourglass-split'],
        ['label' => $s === 'ditolak' ? 'Ditolak' : 'Disetujui', 'done' => in_array($s, ['disetujui','ditolak']), 'icon' => $s === 'ditolak' ? 'x-lg' : 'check-lg', 'rejected' => $s === 'ditolak'],
    ];
?>
<div class="d-flex my-3">
    <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="status-step <?php echo e(($step['rejected'] ?? false) ? 'rejected' : ($step['done'] ? 'done' : '')); ?>">
            <div class="dot"><i class="bi bi-<?php echo e($step['icon']); ?>"></i></div>
            <div class="small mt-1"><?php echo e($step['label']); ?></div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php /**PATH D:\CELS\resources\views/partials/application-timeline.blade.php ENDPATH**/ ?>