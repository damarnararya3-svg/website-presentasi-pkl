<?php

use App\Http\Controllers\PresentationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PresentationController::class, 'index'])->name('presentation.show');

Route::get('/profil-perusahaan/{cta}', [PresentationController::class, 'profileDetail'])
    ->name('presentation.detail.profile');

Route::get('/perjalanan-pkl/{month}', [PresentationController::class, 'monthDetail'])
    ->name('presentation.detail.month');

// Spesimen sistem visual Fase 2 tetap tersedia sebagai referensi desain.
Route::view('/sistem-visual', 'presentation.visual-system')->name('presentation.visual-system');
