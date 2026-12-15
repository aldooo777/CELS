<?php $__env->startSection('title', 'Paket dan Pembayaran'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="mb-1">Paket dan Pembayaran</h3>
        <p class="text-muted mb-0"><?php echo e($campus->name); ?> · Paket saat ini: <strong><?php echo e($campus->effectivePlanLabel()); ?></strong></p>
    </div>
    <a href="<?php echo e(route('kampus.dashboard')); ?>" class="btn btn-outline-secondary btn-sm">Kembali ke Dashboard</a>
</div>
<?php if($errors->has('payment')): ?>
    <div class="alert alert-danger"><?php echo e($errors->first('payment')); ?></div>
<?php endif; ?>
<?php if($campus->status === 'uji_coba' && $campus->hasPremiumAccess()): ?>
    <div class="alert alert-info">Masa uji coba Premium berlaku sampai <?php echo e($campus->trial_ends_at?->translatedFormat('d F Y')); ?>. Jika membeli paket sekarang, masa langganan berbayar dimulai setelah masa uji coba berakhir.</div>
<?php endif; ?>
<?php if($nextSubscription): ?>
    <div class="alert alert-success">Paket Premium yang telah dibayar dijadwalkan mulai <?php echo e($nextSubscription->starts_at->translatedFormat('d F Y')); ?> dan berlaku sampai <?php echo e($nextSubscription->ends_at->translatedFormat('d F Y')); ?>.</div>
<?php endif; ?>
<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="card h-100 border-0 shadow-sm <?php echo e(! $campus->hasPremiumAccess() ? 'border border-primary' : ''); ?>">
            <div class="card-body p-4">
                <span class="badge text-bg-secondary mb-2">Paket Gratis</span>
                <h4>Dasar pengelolaan PDLK</h4>
                <div class="display-6 fw-bold mb-2">Rp0</div>
                <p class="text-muted">Untuk kampus yang membutuhkan fitur publikasi dan seleksi dasar.</p>
                <ul class="small ps-3 mb-3">
                    <li>Profil perguruan tinggi</li>
                    <li>Maksimal 3 lowongan aktif</li>
                    <li>Menerima dan melihat pendaftaran pada setiap lowongan</li>
                    <li>Memeriksa CV dan dokumen pendaftar</li>
                    <li>Memperbarui status dan mengumumkan hasil seleksi</li>
                </ul>
                <?php if(! $campus->hasPremiumAccess()): ?>
                    <span class="badge text-bg-primary">Paket yang digunakan saat ini</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <span class="badge text-bg-success mb-2">Paket Premium</span>
                <h4>Pengelolaan PDLK lebih lengkap</h4>
                <p class="text-muted">Seluruh fitur Gratis, ditambah kapasitas publikasi dan pengelolaan data.</p>
                <ul class="small ps-3 mb-0">
                    <li>Lowongan aktif tanpa batas</li>
                    <li>Rekap data pendaftar</li>
                    <li>Ekspor data pendaftar ke Excel / CSV</li>
                    <li>Dashboard statistik pendaftaran dan seleksi</li>
                    <li>Direktori dan verifikasi data mahasiswa</li>
                    <li>Impor mahasiswa secara massal melalui Excel / CSV</li>
                    <li>Logbook, penilaian, evaluasi, dan riwayat kegiatan <span class="text-muted">(Segera Hadir)</span></li>
                    <li>Bantuan teknis prioritas <span class="text-muted">(sesuai kesiapan layanan)</span></li>
                </ul>
                <?php if($campus->hasPremiumAccess()): ?>
                    <span class="badge text-bg-success mt-3">Paket Premium aktif</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<div class="row g-3 mb-4">
    <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4">
                    <span class="badge text-bg-success mb-2">Premium</span>
                    <h4><?php echo e($plan['label']); ?></h4>
                    <div class="display-6 fw-bold mb-2">Rp<?php echo e(number_format($plan['amount'], 0, ',', '.')); ?></div>
                    <p class="text-muted">Masa akses <?php echo e($plan['months']); ?> bulan. Mencakup seluruh fitur Gratis serta lowongan tanpa batas, rekap pendaftar, ekspor data, dan dashboard statistik.</p>
                    <form method="POST" action="<?php echo e(route('kampus.billing.checkout')); ?>">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="plan" value="<?php echo e($key); ?>">
                        <button class="btn btn-cels-cta w-100" type="submit">Bayar dengan Midtrans</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div class="card">
    <div class="card-body">
        <h5 class="mb-3">Riwayat Pembayaran</h5>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Tanggal</th><th>Nomor Pesanan</th><th>Paket</th><th>Jumlah</th><th>Status</th></tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($payment->created_at->format('d/m/Y H:i')); ?></td>
                        <td><small><?php echo e($payment->order_id); ?></small></td>
                        <td><?php echo e($plans[$payment->plan]['label'] ?? $payment->plan); ?></td>
                        <td>Rp<?php echo e(number_format($payment->amount, 0, ',', '.')); ?></td>
                        <td>
                            <?php ($badge = ['paid' => 'success', 'pending' => 'warning', 'failed' => 'danger', 'expired' => 'secondary'][$payment->status] ?? 'secondary'); ?>
                            <span class="badge text-bg-<?php echo e($badge); ?>"><?php echo e(strtoupper($payment->status)); ?></span>
                            <?php if($payment->status === 'pending'): ?>
                                <form method="POST" action="<?php echo e(route('kampus.billing.reconcile', $payment)); ?>" class="mt-1">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-link btn-sm p-0">Periksa status</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada transaksi.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php echo e($payments->links()); ?>

    </div>
</div>
<div class="small text-muted mt-3">Pembayaran diproses melalui Midtrans. Paket Premium hanya diaktifkan setelah status transaksi terverifikasi di server CELS.</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CELS\resources\views/kampus/billing/index.blade.php ENDPATH**/ ?>