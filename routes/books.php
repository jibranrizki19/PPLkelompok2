<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'can:access-student-dashboard'])->group(function (): void {
    Route::get('/catalog', [BookController::class, 'catalog'])->name('books.catalog');
    Route::get('/books/{book}/photo', [BookController::class, 'photo'])->name('books.photo');
    Route::resource('books', BookController::class)->except(['show']);
});
