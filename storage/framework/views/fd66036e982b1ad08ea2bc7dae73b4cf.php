
<?php
    $size = $size ?? 40;
    $initials = collect(preg_split('/\s+/', trim($user->name)))
        ->filter()->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('');
?>
<?php if($user->avatar_path): ?>
    <img src="<?php echo e(route('profile.photo', $user)); ?>?v=<?php echo e($user->updated_at?->timestamp); ?>" alt="Foto <?php echo e($user->name); ?>"
         class="avatar <?php if($ring ?? false): ?> avatar-ring <?php endif; ?>" style="width:<?php echo e($size); ?>px;height:<?php echo e($size); ?>px">
<?php else: ?>
    <span class="avatar avatar-initials <?php if($ring ?? false): ?> avatar-ring <?php endif; ?>"
          style="width:<?php echo e($size); ?>px;height:<?php echo e($size); ?>px;font-size:<?php echo e(round($size * 0.4)); ?>px" aria-hidden="true"><?php echo e($initials); ?></span>
<?php endif; ?>
<?php /**PATH D:\CELS\resources\views/partials/avatar.blade.php ENDPATH**/ ?>