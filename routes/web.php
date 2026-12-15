<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\StudentRegisterController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\CampusRegistrationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemoRequestController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Kampus;
use App\Http\Controllers\Kampus\BillingController;
use App\Http\Controllers\Mahasiswa;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| GUEST (pengunjung tanpa akun)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/kontak', [DemoRequestController::class, 'store'])->middleware('throttle:5,1')->name('demo-requests.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);

    // Registrasi mahasiswa (gratis)
    Route::get('/daftar', [StudentRegisterController::class, 'create'])->name('register');
    Route::post('/daftar', [StudentRegisterController::class, 'store']);

    // Daftarkan Kampus (pintu penjualan)
    Route::get('/daftarkan-kampus', [CampusRegistrationController::class, 'create'])->name('campus-registration.create');
    Route::post('/daftarkan-kampus', [CampusRegistrationController::class, 'store'])->name('campus-registration.store');
});

/*
|--------------------------------------------------------------------------
| SEMUA PENGGUNA LOGIN
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Pusat notifikasi in-app untuk mahasiswa dan admin kampus.
    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::post('/notifikasi/{notification}/baca', [NotificationController::class, 'read'])->name('notifications.read');

    // Profil Saya (semua peran)
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/kata-sandi', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profil/foto', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('/profil/foto', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');
    Route::get('/profil/foto/{user}', [ProfileController::class, 'photo'])->name('profile.photo');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Verifikasi email untuk mahasiswa dari perguruan tinggi nonmitra.
    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('/email/verification-notification', [VerificationController::class, 'send'])->middleware('throttle:6,1')->name('verification.send');

    // Halaman tunggu: mahasiswa mitra menunggu diverifikasi admin kampus; mahasiswa eksternal menunggu verifikasi email.
    Route::get('/menunggu-verifikasi', [VerificationController::class, 'notice'])->name('verification.notice');
});

/*
|--------------------------------------------------------------------------
| ADMIN CELS
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin_cels'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/verifikasi-kampus', [Admin\CampusRegistrationController::class, 'index'])->name('registrations.index');
    Route::get('/verifikasi-kampus/{registration}', [Admin\CampusRegistrationController::class, 'show'])->name('registrations.show');
    Route::get('/verifikasi-kampus/{registration}/dokumen', [Admin\CampusRegistrationController::class, 'document'])->name('registrations.document');
    Route::post('/verifikasi-kampus/{registration}/setujui', [Admin\CampusRegistrationController::class, 'approve'])->name('registrations.approve');
    Route::post('/verifikasi-kampus/{registration}/tolak', [Admin\CampusRegistrationController::class, 'reject'])->name('registrations.reject');

    Route::get('/permintaan-demo', [Admin\DemoRequestController::class, 'index'])->name('demo-requests.index');
    Route::patch('/permintaan-demo/{demoRequest}', [Admin\DemoRequestController::class, 'toggle'])->name('demo-requests.toggle');

    Route::get('/mahasiswa', [Admin\StudentController::class, 'index'])->name('students.index');
    Route::get('/mahasiswa/{student}', [Admin\StudentController::class, 'show'])->name('students.show');
    Route::get('/program', [Admin\ProgramController::class, 'index'])->name('programs.index');
    Route::get('/program/{program}', [Admin\ProgramController::class, 'show'])->name('programs.show');
    Route::get('/kampus', [Admin\CampusController::class, 'index'])->name('campuses.index');
    Route::patch('/kampus/{campus}/langganan', [Admin\CampusController::class, 'updateSubscription'])->name('campuses.subscription');
});

/*
|--------------------------------------------------------------------------
| ADMIN KAMPUS (kemahasiswaan / unit PDLK)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin_kampus'])->prefix('kampus')->name('kampus.')->group(function () {
    // Halaman langganan tetap dapat diakses ketika masa Premium/trial sudah berakhir.
    Route::get('/langganan', [BillingController::class, 'index'])->name('billing.index');
    Route::post('/langganan/checkout', [BillingController::class, 'checkout'])->middleware('throttle:5,1')->name('billing.checkout');
    Route::get('/langganan/hasil', [BillingController::class, 'result'])->name('billing.result');
    Route::post('/langganan/{payment}/cek-status', [BillingController::class, 'reconcile'])->name('billing.reconcile');
    // Halaman status saat pendaftaran kampus masih menunggu / ditolak
    Route::get('/status', [Kampus\DashboardController::class, 'status'])->name('status');

    Route::middleware('campus.active')->group(function () {
        Route::get('/', [Kampus\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('program', Kampus\ProgramController::class)
            ->parameters(['program' => 'program'])->names('programs');
        Route::patch('/program/{program}/posting', [Kampus\ProgramController::class, 'publish'])->name('programs.publish');

        Route::get('/pendaftar/{application}', [Kampus\ApplicationController::class, 'show'])->name('applications.show');
        Route::patch('/pendaftar/{application}/status', [Kampus\ApplicationController::class, 'updateStatus'])->name('applications.status');
        Route::get('/pendaftar/{application}/berkas/{type}', [Kampus\ApplicationController::class, 'download'])
            ->whereIn('type', ['cv', 'dokumen'])->name('applications.download');

        // Modul pengelolaan data dan analitik hanya untuk kampus dengan Premium aktif.
        // Semua endpoint, termasuk template impor dan aksi POST, dilindungi middleware ini.
        Route::middleware('campus.premium')->group(function () {
            Route::get('/rekap', [Kampus\ReportController::class, 'index'])->name('reports.index');
            Route::get('/rekap/ekspor', [Kampus\ReportController::class, 'export'])->name('reports.export');

            Route::get('/mahasiswa', [Kampus\StudentController::class, 'index'])->name('students.index');
            Route::post('/mahasiswa/{student}/verifikasi', [Kampus\StudentController::class, 'verify'])->name('students.verify');

            // Impor mahasiswa dari Excel
            Route::get('/mahasiswa/impor', [Kampus\StudentImportController::class, 'create'])->name('students.import');
            Route::get('/mahasiswa/impor/template', [Kampus\StudentImportController::class, 'template'])->name('students.import.template');
            Route::post('/mahasiswa/impor', [Kampus\StudentImportController::class, 'preview'])->name('students.import.preview');
            Route::post('/mahasiswa/impor/simpan', [Kampus\StudentImportController::class, 'store'])->name('students.import.store');
            Route::delete('/mahasiswa/impor', [Kampus\StudentImportController::class, 'cancel'])->name('students.import.cancel');
        });
    });
});

/*
|--------------------------------------------------------------------------
| MAHASISWA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:mahasiswa', 'verified'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/', [Mahasiswa\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/program', [Mahasiswa\ProgramController::class, 'index'])->name('programs.index');
    Route::get('/program/{program}', [Mahasiswa\ProgramController::class, 'show'])->name('programs.show');

    Route::get('/program/{program}/daftar', [Mahasiswa\ApplicationController::class, 'create'])->name('applications.create');
    Route::post('/program/{program}/daftar', [Mahasiswa\ApplicationController::class, 'store'])->name('applications.store');

    Route::get('/pendaftaran', [Mahasiswa\ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/pendaftaran/{application}', [Mahasiswa\ApplicationController::class, 'show'])->name('applications.show');
});
