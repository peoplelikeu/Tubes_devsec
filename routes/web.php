<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ScreeningController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NurseController;
use App\Http\Controllers\GeneralDoctorController;
use App\Http\Controllers\SpecialistDoctorController;
use App\Http\Controllers\AdminController;

// Halaman utama
Route::get('/', function () {
    return view('home');
})->name('home');

// Login dan registrasi hanya untuk pengguna yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [RegistrationController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [RegistrationController::class, 'register']);
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Semua halaman yang membutuhkan login
Route::middleware('auth')->group(function () {

    // Dashboard utama yang mengarahkan pengguna sesuai role
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ==========================================
    // ADMIN
    // ==========================================
    Route::middleware('role:admin')->group(function () {

        Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
            ->name('admin.dashboard');

        // Daftar pengguna
        Route::get('/admin/pengguna', [AdminController::class, 'users'])
            ->name('admin.users');

        // Form tambah akun
        Route::get('/admin/pengguna/tambah', [AdminController::class, 'createUser'])
            ->name('admin.users.create');

        // Simpan akun baru
        Route::post('/admin/pengguna', [AdminController::class, 'storeUser'])
            ->name('admin.users.store');

        // Form edit akun
        Route::get('/admin/pengguna/{user}/edit', [AdminController::class, 'editUser'])
            ->name('admin.users.edit');

        // Update akun
        Route::put('/admin/pengguna/{user}', [AdminController::class, 'updateUser'])
            ->name('admin.users.update');

        // Aktif/nonaktif akun
        Route::patch('/admin/pengguna/{user}/status', [AdminController::class, 'toggleUserStatus'])
            ->name('admin.users.toggle-status');

        // Detail pengguna
        Route::get('/admin/pengguna/{user}', [AdminController::class, 'showUser'])
            ->name('admin.users.show');
    });

    // ==========================================
    // PERAWAT
    // ==========================================
    Route::middleware('role:nurse')->group(function () {

        Route::get('/perawat/dashboard', [NurseController::class, 'dashboard'])
            ->name('nurse.dashboard');

        // Daftar antrean pasien
        Route::get('/perawat/antrean', [NurseController::class, 'index'])
            ->name('nurse.queues');

        // Mengubah status antrean
        Route::post('/perawat/antrean/{queue}/status', [NurseController::class, 'updateStatus'])
            ->name('nurse.queues.update');

        // Detail skrining pasien
        Route::get('/perawat/antrean/{queue}/skrining', [NurseController::class, 'screening'])
            ->name('nurse.queues.screening');
    });

    // ==========================================
    // DOKTER UMUM
    // ==========================================
    Route::middleware('role:general_doctor')->group(function () {

        Route::get('/dokter-umum/dashboard', [GeneralDoctorController::class, 'dashboard'])
            ->name('general-doctor.dashboard');

        // Form pemeriksaan pasien
        Route::get('/dokter-umum/pemeriksaan/{screening}', [
            GeneralDoctorController::class,
            'createExamination'
        ])->name('general-doctor.examination');

        // Simpan hasil pemeriksaan
        Route::post('/dokter-umum/pemeriksaan/{screening}', [
            GeneralDoctorController::class,
            'storeExamination'
        ])->name('general-doctor.examination.store');

        // Riwayat pemeriksaan dokter umum
        Route::get('/dokter-umum/riwayat-pemeriksaan', [
            GeneralDoctorController::class,
            'history'
        ])->name('general-doctor.history');
    });

    // ==========================================
    // DOKTER SPESIALIS
    // ==========================================
    Route::middleware('role:specialist_doctor')->group(function () {

        // Dashboard dokter spesialis
        Route::get('/dokter-spesialis/dashboard', [
            SpecialistDoctorController::class,
            'dashboard'
        ])->name('specialist-doctor.dashboard');

        // Form pemeriksaan lanjutan
        Route::get('/dokter-spesialis/pemeriksaan/{examination}', [
            SpecialistDoctorController::class,
            'createExamination'
        ])->name('specialist-doctor.examination');

        // Simpan pemeriksaan lanjutan
        Route::post('/dokter-spesialis/pemeriksaan/{examination}', [
            SpecialistDoctorController::class,
            'storeExamination'
        ])->name('specialist-doctor.examination.store');

        // Detail riwayat pemeriksaan spesialis
        Route::get('/dokter-spesialis/riwayat/{specialistExamination}', [
            SpecialistDoctorController::class,
            'showExamination'
        ])->name('specialist-doctor.examination.detail');
    });

    // ==========================================
    // PASIEN
    // ==========================================
    Route::middleware('role:patient')->group(function () {

        // Dashboard pasien
        Route::get('/pasien/dashboard', [PatientController::class, 'dashboard'])
            ->name('patient.dashboard');

        // Halaman awal pasien
        Route::get('/pasien', [PatientController::class, 'create'])
            ->name('patient.create');

        // Form skrining
        Route::get('/skrining/{patient}', [ScreeningController::class, 'create'])
            ->name('screening.create');

        // Simpan skrining dan buat antrean
        Route::post('/skrining/{patient}', [ScreeningController::class, 'store'])
            ->name('screening.store');

        // Detail nomor antrean
        Route::get('/antrean/{queue}', [ScreeningController::class, 'queue'])
            ->name('queue.show');

        // Detail riwayat pemeriksaan pasien
        Route::get('/pasien/riwayat/{examination}', [
            PatientController::class,
            'showExamination'
        ])->name('patient.examination.detail');
    });
});
