<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\StudentController;

// --- Rute Utama Praktikum (PageController) ---
Route::get('/', [PageController::class, 'beranda'])->name('beranda');
Route::get('/mahasiswa', [PageController::class, 'mahasiswa'])->name('mahasiswa');
Route::get('/kegiatan', [PageController::class, 'kegiatan'])->name('kegiatan');
Route::get('/tentang', [PageController::class, 'tentang'])->name('tentang'); // <-- Tambahkan ini
Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');

// --- Rute Tambahan Tugas 2 (InformasiController - Katalog Buku) ---
Route::get('/buku', [InformasiController::class, 'beranda'])->name('buku.beranda');
Route::get('/buku/katalog', [InformasiController::class, 'katalog'])->name('buku.katalog');
Route::get('/buku/tentang', [InformasiController::class, 'tentang'])->name('buku.tentang');

Route::resource('students', StudentController::class)->except('show');
