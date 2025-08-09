<?php

use App\Http\Controllers\DocumentRequestController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');
    Route::get('/create', [DocumentRequestController::class, 'create'])->name('create.index');
    Route::post('/submit', [DocumentRequestController::class, 'store'])->name('request.store');
    Route::get('/admin', [DocumentRequestController::class, 'admin']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
