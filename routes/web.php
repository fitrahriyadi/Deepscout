<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExpeditionController;

// Halaman utama (Dashboard)
Route::get('/', [ExpeditionController::class, 'index'])->name('dashboard');

// Tombol mulai ekspedisi baru
Route::post('/expedition/start', [ExpeditionController::class, 'start'])->name('expedition.start');

// Halaman utama saat menyelam
Route::get('/expedition/{id}', [ExpeditionController::class, 'show'])->name('expedition.show');

// API untuk mencatat hewan yang diklik di background
Route::post('/expedition/{id}/click', [ExpeditionController::class, 'clickAnimal'])->name('expedition.click');

// API untuk menyimpan skor akhir saat kuis selesai
Route::post('/expedition/{id}/finish', [ExpeditionController::class, 'finish'])->name('expedition.finish');