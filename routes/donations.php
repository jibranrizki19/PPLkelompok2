<?php

use App\Http\Controllers\BarterController;
use App\Http\Controllers\DonationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'can:access-student-dashboard'])->group(function (): void {
    Route::get('/barters', [BarterController::class, 'index'])->name('barters.index');
    Route::get('/books/{book}/barters/create', [BarterController::class, 'create'])->name('barters.create');
    Route::post('/books/{book}/barters', [BarterController::class, 'store'])->name('barters.store');
    Route::patch('/barters/{barter}', [BarterController::class, 'update'])->name('barters.update');

    Route::get('/donations', [DonationController::class, 'index'])->name('donations.index');
    Route::post('/books/{book}/donations', [DonationController::class, 'store'])->name('donations.store');
    Route::patch('/donations/{donation}', [DonationController::class, 'update'])->name('donations.update');
});
