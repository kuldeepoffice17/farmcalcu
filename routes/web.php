<?php

use App\Http\Controllers\FarmerController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [FarmerController::class, 'index'])->name('dashboard');
Route::post('/farmers', [FarmerController::class, 'store'])->name('farmers.store');
Route::put('/farmers/{farmer}', [FarmerController::class, 'update'])->name('farmers.update');
Route::delete('/farmers/{farmer}', [FarmerController::class, 'destroy'])->name('farmers.destroy');

require __DIR__.'/auth.php';