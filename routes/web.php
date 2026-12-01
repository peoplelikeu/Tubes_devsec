<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ScreeningController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\DashboardController;

// Halaman Utama
Route::get('/', fn () => view('home'));

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Register
Route::get('/register', [RegistrationController::class, 'showRegister'])->name('register');
Route::post('/register', [RegistrationController::class, 'register']);

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard dan Role
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        // Route khusus admin
    });

    Route::middleware('role:nurse')->group(function () {
        // Route khusus perawat
    });

    Route::middleware('role:general_doctor')->group(function () {
        // Route khusus dokter umum
    });

    Route::middleware('role:specialist_doctor')->group(function () {
        // Route khusus dokter spesialis
    });

    Route::middleware('role:patient')->group(function () {
        // Route khusus pasien
    });
});

// Pasien dan Skrining
Route::get('/pasien', [PatientController::class, 'create'])->name('patient.create');
Route::post('/pasien', [PatientController::class, 'store'])->name('patient.store');

Route::get('/skrining/{patient}', [ScreeningController::class, 'create'])->name('screening.create');
Route::post('/skrining/{patient}', [ScreeningController::class, 'store'])->name('screening.store');

Route::get('/antrean/{queue}', [ScreeningController::class, 'queue'])->name('queue.show');
