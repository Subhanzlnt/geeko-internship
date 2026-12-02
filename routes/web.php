<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\RecruitmentController;
use App\Http\Controllers\InternController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MentorController;
use App\Http\Controllers\MentorMonitoringController;
use App\Http\Controllers\AdminBuildingController;
use App\Http\Controllers\AdminCustomerServiceController;
use App\Http\Controllers\AdminTechnicianController;
use App\Http\Controllers\AdminSchoolController;

// 1. Public Routes
Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Registration for Intern Accounts (Email & Password)
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Backwards-compatible aliases
Route::redirect('/loginpanel', '/login');
Route::redirect('/rekrut', '/daftar-magang');
Route::redirect('/registrasi', '/daftar-magang');

// Public Recruitment / Proposal Application Form
Route::get('/daftar-magang', [RecruitmentController::class, 'create'])->name('recruitments.create');
Route::post('/daftar-magang', [RecruitmentController::class, 'store'])->name('recruitments.store');

// 2. Authenticated Routes (All logged-in roles)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile Management (Lengkapi Data Pribadi Siswa)
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    // Presences (Absensi)
    Route::get('/absensi', [PresenceController::class, 'index'])->name('presences.index');
    Route::get('/absensi/masuk', [PresenceController::class, 'create'])->name('presences.create');
    Route::post('/absensi/masuk', [PresenceController::class, 'store'])->name('presences.store');
    Route::post('/absensi/pulang', [PresenceController::class, 'storeOut'])->name('presences.storeOut');

    // Logbooks
    Route::get('/logbooks/ajax/jobdesks/{category}', [LogbookController::class, 'getJobdesksByCategory'])->name('logbooks.ajax.jobdesks');
    Route::resource('logbooks', LogbookController::class)->only(['index', 'create', 'store', 'show']);

    // Admin Only Intern CRUD (Create, Store, Edit, Update, Delete - Mentor tidak boleh tambah/ubah/hapus siswa)
    Route::middleware('role:admin')->group(function () {
        Route::get('/interns/create', [InternController::class, 'create'])->name('interns.create');
        Route::post('/interns', [InternController::class, 'store'])->name('interns.store');
        Route::get('/interns/{intern}/edit', [InternController::class, 'edit'])->name('interns.edit');
        Route::put('/interns/{intern}', [InternController::class, 'update'])->name('interns.update');
        Route::patch('/interns/{intern}', [InternController::class, 'update']);
        Route::delete('/interns/{intern}', [InternController::class, 'destroy'])->name('interns.destroy');

        // Hapus Logbook (Khusus Admin)
        Route::delete('/logbooks/{logbook}', [LogbookController::class, 'destroy'])->name('logbooks.destroy');
    });

    // Mentor & Admin Monitoring Routes
    Route::middleware('role:admin,mentor')->group(function () {
        // Monitoring Siswa Magang (Kehadiran, Logbook, Poin, Penempatan)
        Route::get('/pembimbing/monitoring', [MentorMonitoringController::class, 'index'])->name('mentor.monitoring');

        // Intern List & Detail (Mentor hanya melihat siswa dari instansi asalnya)
        Route::get('/interns', [InternController::class, 'index'])->name('interns.index');
        Route::get('/interns/{intern}', [InternController::class, 'show'])->name('interns.show');

        // Recruitment Review
        Route::get('/admin/pendaftaran', [RecruitmentController::class, 'index'])->name('admin.recruitments.index');
        Route::get('/admin/pendaftaran/{recruitment}', [RecruitmentController::class, 'show'])->name('admin.recruitments.show');
        Route::post('/admin/pendaftaran/{recruitment}/status', [RecruitmentController::class, 'updateStatus'])->name('admin.recruitments.updateStatus');
    });

    // Admin Only Master CRUD Routes
    Route::middleware('role:admin')->group(function () {
        // 0. Asal Sekolah / Universitas (Instansi Pendidikan Siswa)
        Route::resource('admin/schools', AdminSchoolController::class, [
            'names' => 'admin.schools',
            'parameters' => ['schools' => 'school']
        ]);

        // 1. Akun Guru / Pembimbing
        Route::resource('admin/mentors', MentorController::class, ['names' => 'admin.mentors']);

        // 2. Tempat Magang / Cabang Geeko
        Route::resource('admin/cabang', AdminBuildingController::class, [
            'names' => 'admin.buildings',
            'parameters' => ['cabang' => 'building']
        ]);

        // 3. Customer Service Cabang
        Route::resource('admin/customer-services', AdminCustomerServiceController::class, ['names' => 'admin.customer-services']);

        // 4. Teknisi Cabang
        Route::resource('admin/technicians', AdminTechnicianController::class, ['names' => 'admin.technicians']);
    });
});
