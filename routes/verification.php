<?php

use App\Http\Controllers\AdminKtmVerificationController;
use App\Http\Controllers\KtmVerificationController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function (): void {
    Route::middleware('can:access-student-dashboard')->group(function (): void {
        Route::get('/student/verification', [KtmVerificationController::class, 'index'])->name('student.verification.index');
        Route::post('/student/verification', [KtmVerificationController::class, 'store'])->name('student.verification.store');
    });

    Route::middleware('can:access-admin-dashboard')->group(function (): void {
        Route::get('/admin/verification', [AdminKtmVerificationController::class, 'index'])->name('admin.verification.index');
        Route::patch('/admin/verification/{verification}', [AdminKtmVerificationController::class, 'update'])->name('admin.verification.update');
    });

    Route::get('/verification/{verification}/photo', [KtmVerificationController::class, 'photo'])->name('verification.photo');
});
