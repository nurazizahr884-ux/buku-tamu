<?php

use Illuminate\Support\Facades\Route;

// Ganti tema (semua bisa akses)
Route::post('/ganti-tema', [TemaController::class, 'ganti'])->name('ganti.tema');

// Halaman umum (tamu)
Route::get('/', fn() => view('welcome'));
Route::get('/welcome', fn() => view('welcome'));
Route::get('/bukutamu', fn() => view('welcome_form'));

// Login admin
Route::get('/login', fn() => view('login'))->name('login');

// Admin area - diproteksi frontend pakai token (bukan middleware Laravel)
Route::get('/admin/Beranda', fn() => view('Beranda'));
Route::get('/Beranda', fn() => view('Beranda'));
Route::get('/admin/Daftar_Tamu', fn() => view('Daftar_Tamu'));
Route::get('/admin/regist', fn() => view('regist'));
