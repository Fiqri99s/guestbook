<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WishController;

// Rute Buku Tamu (HP Tamu / Scan QR)
Route::get('/wish', [WishController::class, 'index'])->name('wish.index');
Route::post('/wish', [WishController::class, 'store'])->name('wish.store');

// Rute Monitor Layar TV Utama Gedung
Route::get('/monitor', [WishController::class, 'monitor'])->name('wish.monitor');

// Rute API untuk penyuplai data real-time monitor (Dipanggil via AJAX Fetch di Javascript)
Route::get('/api/latest-wishes', [WishController::class, 'getLatestWishes'])->name('api.wishes');