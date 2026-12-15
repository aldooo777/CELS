<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Beranda'); ?> · CELS - <?php echo e(config('cels.longname')); ?></title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/cels-logo.png')); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/cels.css')); ?>?v=<?php echo e(filemtime(public_path('css/cels.css'))); ?>" rel="stylesheet">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="<?php echo $__env->yieldContent('body-class'); ?>">


<div class="sticky-nav-wrapper">
    
    <div class="nav-topbar">
        <div class="container d-flex justify-content-between align-items-center">
            <span class="d-none d-md-inline-flex align-items-center">
                <i class="bi bi-shield-check me-2 text-info"></i>
                <?php echo e(config('cels.longname')); ?> &bull; Layanan Resmi PDLK Perguruan Tinggi
            </span>
            <div class="d-flex align-items-center gap-3 ms-auto">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('notifications.index')); ?>" class="position-relative text-white text-decoration-none me-1" aria-label="Notifikasi" title="Notifikasi">
                        <i class="bi bi-bell fs-5"></i>
                        <?php ($unreadNotificationsCount = auth()->user()->unreadNotifications()->count()); ?>
                        <?php if($unreadNotificationsCount > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem"><?php echo e($unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount); ?></span>
                        <?php endif; ?>
                    </a>
                    <?php echo $__env->make('partials.account-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php else: ?>
                    <a href="<?php echo e(route('register')); ?>"><i class="bi bi-mortarboard me-1"></i>Daftar Mahasiswa</a>
                    <a class="btn-login" href="<?php echo e(route('login')); ?>"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <nav class="navbar navbar-expand-lg nav-main">
        <div class="container">
            <a class="navbar-brand text-decoration-none d-flex flex-row align-items-center gap-2" href="<?php echo e(auth()->check() ? route('dashboard') : route('home')); ?>">
    <img src="<?php echo e(asset('images/cels-logo.png')); ?>" alt="Logo CELS" class="brand-logo">
    <div>
        <div class="d-flex align-items-center">
            <span class="me-2 fw-bold text-white fs-3">CELS</span>
            <span class="badge bg-white py-1 px-2 brand-badge">SaaS</span>
        </div>
        <span class="brand-tagline d-block"><?php echo e(config('cels.tagline')); ?></span>
    </div>
</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#celsNavbarNav"
                    aria-controls="celsNavbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="celsNavbarNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                    <?php if(auth()->guard()->check()): ?>
                        <?php ($u = auth()->user()); ?>
                        <?php if($u->isAdminCels()): ?>
                            <li class="nav-item"><a class="nav-link <?php if(request()->routeIs('admin.dashboard')): ?> active <?php endif; ?>" href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link <?php if(request()->routeIs('admin.registrations.*')): ?> active <?php endif; ?>" href="<?php echo e(route('admin.registrations.index')); ?>">Verifikasi Kampus</a></li>
                            <li class="nav-item"><a class="nav-link <?php if(request()->routeIs('admin.campuses.*')): ?> active <?php endif; ?>" href="<?php echo e(route('admin.campuses.index')); ?>">Kampus &amp; Langganan</a></li>
                            <li class="nav-item"><a class="nav-link <?php if(request()->routeIs('admin.demo-requests.*')): ?> active <?php endif; ?>" href="<?php echo e(route('admin.demo-requests.index')); ?>">Permintaan Demo</a></li>
                        <?php elseif($u->isAdminKampus() && $u->campus): ?>
                            <?php if($u->campus->isActive()): ?>
                                <li class="nav-item"><a class="nav-link <?php if(request()->routeIs('kampus.dashboard')): ?> active <?php endif; ?>" href="<?php echo e(route('kampus.dashboard')); ?>">Dashboard</a></li>
                                <li class="nav-item"><a class="nav-link <?php if(request()->routeIs('kampus.programs.*', 'kampus.applications.*')): ?> active <?php endif; ?>" href="<?php echo e(route('kampus.programs.index')); ?>">Program</a></li>
                                <?php if($u->campus->hasPremiumAccess()): ?>
                                    <li class="nav-item"><a class="nav-link <?php if(request()->routeIs('kampus.students.*')): ?> active <?php endif; ?>" href="<?php echo e(route('kampus.students.index')); ?>">Mahasiswa</a></li>
                                    <li class="nav-item"><a class="nav-link <?php if(request()->routeIs('kampus.reports.*')): ?> active <?php endif; ?>" href="<?php echo e(route('kampus.reports.index')); ?>">Rekap &amp; Ekspor</a></li>
                                <?php endif; ?>
                            <?php endif; ?>
                            <li class="nav-item"><a class="nav-link <?php if(request()->routeIs('kampus.billing.*')): ?> active <?php endif; ?>" href="<?php echo e(route('kampus.billing.index')); ?>">Langganan</a></li>
                            <?php if($u->campus->isActive()): ?>
                                <li class="nav-item ms-lg-2 mt-2 mt-lg-0"><a class="btn btn-cels-cta text-nowrap" href="<?php echo e(route('kampus.programs.create')); ?>"><i class="bi bi-plus-lg"></i> Posting Program</a></li>
                            <?php endif; ?>
                        <?php elseif($u->isMahasiswa() && $u->hasVerifiedEmail()): ?>
                            <li class="nav-item"><a class="nav-link <?php if(request()->routeIs('mahasiswa.dashboard')): ?> active <?php endif; ?>" href="<?php echo e(route('mahasiswa.dashboard')); ?>">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link <?php if(request()->routeIs('mahasiswa.programs.*')): ?> active <?php endif; ?>" href="<?php echo e(route('mahasiswa.programs.index')); ?>">Program</a></li>
                            <li class="nav-item"><a class="nav-link <?php if(request()->routeIs('mahasiswa.applications.*')): ?> active <?php endif; ?>" href="<?php echo e(route('mahasiswa.applications.index')); ?>">Pendaftaran Saya</a></li>
                        <?php endif; ?>
                    <?php else: ?>
                        <?php ($home = request()->routeIs('home') ? '' : route('home')); ?>
                        <?php $__currentLoopData = ['beranda' => 'Beranda', 'program' => 'Program', 'masalah' => 'Masalah', 'fitur' => 'Fitur', 'cara-kerja' => 'Cara Kerja', 'paket' => 'Paket', 'kabar' => 'Kabar', 'faq' => 'FAQ', 'kontak' => 'Kontak']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $anchor => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="nav-item"><a class="nav-link" href="<?php echo e($home); ?>#<?php echo e($anchor); ?>"><?php echo e($label); ?></a></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                            <a class="btn btn-cels-cta text-nowrap" href="<?php echo e(route('campus-registration.create')); ?>">Daftarkan Kampus</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</div>

<main>
    <?php if (! empty(trim($__env->yieldContent('page')))): ?>
        
        <?php echo $__env->yieldContent('page'); ?>
    <?php else: ?>
        <div class="container py-4">
            <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    <?php endif; ?>
</main>


<?php if (! empty(trim($__env->yieldContent('full-footer')))): ?>
    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php else: ?>
    <footer class="cels-footer compact">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center small text-white-50">
            <div>&copy; <?php echo e(date('Y')); ?> CELS - <?php echo e(config('cels.longname')); ?></div>
            <div class="mt-2 mt-sm-0"><span class="text-warning">●</span> <?php echo e(config('cels.tagline')); ?></div>
        </div>
    </footer>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo e(asset('js/cels.js')); ?>?v=<?php echo e(filemtime(public_path('js/cels.js'))); ?>"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\CELS\resources\views/layouts/app.blade.php ENDPATH**/ ?>