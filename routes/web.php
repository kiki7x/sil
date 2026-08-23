<?php

use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::post('/api/track', [LandingController::class, 'track'])->name('tracking.search');
Route::get('/dokumen-template/{id}/download', [LandingController::class, 'downloadTemplate'])->name('template.download');

