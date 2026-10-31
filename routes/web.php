<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\RecruitmentController;
use App\Http\Controllers\InternController;
use App\Http\Controllers\LandingController;

// 1. Public Routes
Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Backwards-compatible aliases
Route::redirect('/loginpanel', '/login');
Route::redirect('/rekrut', '/daftar-magang');
Route::redirect('/registrasi', '/daftar-magang');

// Public Recruitment Form
Route::get('/daftar-magang', [RecruitmentController::class, 'create'])->name('recruitments.create');
Route::post('/daftar-magang', [RecruitmentController::class, 'store'])->name('recruitments.store');

// 2. Authenticated Routes (All logged-in roles)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Presences (Absensi)
    Route::get('/absensi', [PresenceController::class, 'index'])->name('presences.index');
    Route::get('/absensi/masuk', [PresenceController::class, 'create'])->name('presences.create');
    Route::post('/absensi/masuk', [PresenceController::class, 'store'])->name('presences.store');
    Route::post('/absensi/pulang', [PresenceController::class, 'storeOut'])->name('presences.storeOut');

    // Logbooks
    Route::resource('logbooks', LogbookController::class)->only(['index', 'create', 'store', 'show']);

    // Admin & Mentor Only Routes
    Route::middleware('role:admin,mentor')->group(function () {
        // Intern Management
        Route::resource('interns', InternController::class);

        // Recruitment Review
        Route::get('/admin/pendaftaran', [RecruitmentController::class, 'index'])->name('admin.recruitments.index');
        Route::get('/admin/pendaftaran/{recruitment}', [RecruitmentController::class, 'show'])->name('admin.recruitments.show');
        Route::post('/admin/pendaftaran/{recruitment}/status', [RecruitmentController::class, 'updateStatus'])->name('admin.recruitments.updateStatus');

        // Logbook Review
        Route::post('/logbooks/{logbook}/review', [LogbookController::class, 'review'])->name('logbooks.review');
    });
});
