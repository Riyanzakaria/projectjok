<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\PricingController;
use Illuminate\Support\Facades\Route;

// Rute Halaman Statis (dikelola oleh PageController)
Route::get('/', [PageController::class, 'beranda'])->name('beranda');
Route::get('/portofolio', [PageController::class, 'portofolio'])->name('portofolio');
Route::get('/tentang-kami', [PageController::class, 'tentangKami'])->name('tentang-kami');
Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');

// Rute Halaman Daftar Harga (dikelola oleh PricingController)
Route::get('/daftar-harga', [PricingController::class, 'index'])->name('daftar-harga');