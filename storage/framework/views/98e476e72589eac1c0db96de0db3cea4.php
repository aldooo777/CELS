
<?php if(! $program->isPublished()): ?>
    <span class="badge text-bg-warning">Draf</span>
<?php else: ?>
    <span class="badge text-bg-primary">Terbit</span>
    <?php if(! $program->is_open): ?><span class="badge text-bg-secondary">Ditutup</span>
    <?php elseif($program->deadline->endOfDay()->isPast()): ?><span class="badge text-bg-secondary">Lewat deadline</span>
    <?php else: ?><span class="badge text-bg-success">Dibuka</span><?php endif; ?>
<?php endif; ?>
<?php /**PATH D:\CELS\resources\views/partials/program-status.blade.php ENDPATH**/ ?>