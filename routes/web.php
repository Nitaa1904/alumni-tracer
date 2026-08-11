<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TracerStudyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home'); // view home kamu
})->middleware(['auth'])->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::resource('alumni', AlumniController::class)
    ->parameters(['alumni' => 'alumni'])
    ->middleware(['auth']);

Route::get('/tracer-study', [TracerStudyController::class, 'index'])
    ->middleware(['auth'])
    ->name('tracer.index');

Route::get('/tracer-study/export', [TracerStudyController::class, 'export'])
    ->name('tracer.export');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';