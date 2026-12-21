<?php

use App\Enums\UserRole;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredStudentController;
use App\Http\Controllers\StudentProfileController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn (): RedirectResponse => redirect()->route('login'))->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    if (app()->environment(['local', 'testing'])) {
        Route::get('/register', [RegisteredStudentController::class, 'create'])->name('register');
        Route::post('/register', [RegisteredStudentController::class, 'store'])
            ->middleware('throttle:10,1')->name('register.store');
    }
});

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', fn (Request $request): RedirectResponse => redirect()->route(
        $request->user()->role->dashboardRoute(),
    ))->name('dashboard');

    Route::view('/admin/dashboard', 'dashboard.show', [
        'workspace' => 'Panel Admin',
        'dashboardRoute' => 'admin.dashboard',
        'heading' => 'Ringkasan pengelolaan',
        'roleLabel' => UserRole::Admin->label(),
        'adminModules' => [
            'ktm-verification' => [
                'label' => 'Verifikasi KTM',
                'icon' => 'M3 6h18v12H3z M7 10h3v4H7z M14 10h4m-4 4h4',
            ],
            'content-moderation' => [
                'label' => 'Moderasi Konten',
                'icon' => 'M12 3l8 4v5c0 5-5 8-8 9-3-1-8-4-8-9V7z M9 12l2 2 4-4',
            ],
            'meeting-points' => [
                'label' => 'Meeting Point',
                'icon' => 'M12 21s7-5 7-11a7 7 0 1 0-14 0c0 6 7 11 7 11z M12 8a2 2 0 1 0 0 4 2 2 0 0 0 0-4z',
            ],
            'users-and-master-data' => [
                'label' => 'Pengguna dan Data Master',
                'icon' => 'M8 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z M2 21v-2a5 5 0 0 1 5-5h2a5 5 0 0 1 5 5v2 M17 4a4 4 0 0 1 0 7m5 10v-2a5 5 0 0 0-4-5',
            ],
        ],
    ])->middleware('can:access-admin-dashboard')->name('admin.dashboard');

    Route::view('/student/dashboard', 'dashboard.show', [
        'workspace' => 'Ruang Mahasiswa',
        'dashboardRoute' => 'student.dashboard',
        'heading' => 'Ruang buku kampus',
        'roleLabel' => UserRole::Student->label(),
    ])->middleware('can:access-student-dashboard')->name('student.dashboard');

    Route::middleware('can:access-student-dashboard')->group(function (): void {
        Route::get('/student/profile', [StudentProfileController::class, 'edit'])->name('student.profile.edit');
        Route::patch('/student/profile', [StudentProfileController::class, 'update'])->name('student.profile.update');
    });

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

require __DIR__.'/donations.php';

require __DIR__.'/books.php';
