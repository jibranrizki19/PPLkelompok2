<?php

use App\Http\Controllers\DonationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'can:access-student-dashboard'])->group(function (): void {
    Route::get('/donations', [DonationController::class, 'index'])->name('donations.index');
    Route::post('/books/{book}/donations', [DonationController::class, 'store'])->name('donations.store');
    Route::patch('/donations/{donation}', [DonationController::class, 'update'])->name('donations.update');
});
