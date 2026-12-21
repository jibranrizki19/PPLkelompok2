<?php

use App\Enums\UserRole;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredStudentController;
use App\Http\Controllers\StudentProfileController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

require __DIR__.'/verification.php';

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
        'adminModules' => config('bookswapping.admin_modules'),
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
