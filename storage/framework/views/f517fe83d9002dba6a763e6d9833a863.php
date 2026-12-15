<?php $__env->startSection('title', 'Permintaan Demo'); ?>
<?php $__env->startSection('content'); ?>
<h3 class="mb-1">Permintaan Demo</h3>
<p class="text-muted">Masuk dari formulir "Minta Demo / Hubungi Kami" di landing page. Calon pelanggan: tindak lanjuti lalu tandai selesai.</p>
<div class="card"><div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead class="table-light"><tr><th>Institusi</th><th>Kontak</th><th>Paket</th><th>Pesan</th><th>Masuk</th><th>Status</th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="<?php echo \Illuminate\Support\Arr::toCssClasses(['opacity-50' => $r->is_handled]); ?>">
                <td class="fw-semibold"><?php echo e($r->institution_name); ?><br><small class="text-muted fw-normal"><?php echo e($r->student_estimate ?: '-'); ?></small></td>
                <td><?php echo e($r->contact_name); ?><br>
                    <small><a href="mailto:<?php echo e($r->email); ?>"><?php echo e($r->email); ?></a> · <?php echo e($r->phone); ?></small></td>
                <td><span class="badge text-bg-light border"><?php echo e($r->packageLabel()); ?></span></td>
                <td class="small" style="max-width:280px"><?php echo e(\Illuminate\Support\Str::limit($r->message, 120) ?: '-'); ?></td>
                <td class="small"><?php echo e($r->created_at->format('d/m/Y H:i')); ?></td>
                <td>
                    <form method="POST" action="<?php echo e(route('admin.demo-requests.toggle', $r)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <button class="btn btn-sm <?php echo e($r->is_handled ? 'btn-outline-secondary' : 'btn-primary'); ?>">
                            <?php echo e($r->is_handled ? 'Selesai ✓' : 'Tandai selesai'); ?>

                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada permintaan demo.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div></div>
<div class="mt-3"><?php echo e($requests->links('pagination::bootstrap-5')); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/admin/demo-requests/index.blade.php ENDPATH**/ ?>