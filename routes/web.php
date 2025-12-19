<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Beranda;
use App\Http\Controllers\DataDiri;
use App\Http\Controllers\Kontak;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\AuthController;

// Halaman utama
Route::get('/', [Beranda::class, 'index'])->name('beranda');

// Halaman Data Diri
Route::get('/datadiri', [DataDiri::class, 'index'])->name('datadiri');

// Halaman Kontak
Route::get('/kontak', [Kontak::class, 'index'])->name('kontak');
Route::post('/kontak/kirim', [Kontak::class, 'kirim'])->name('kontak.kirim');

// CRUD Aktivitas (index, create, store, show, edit, update, destroy)
Route::resource('aktivitas', AktivitasController::class);

// Route tambahan untuk toggle status
Route::patch('aktivitas/{id}/toggle', [AktivitasController::class, 'toggleStatus'])
    ->name('aktivitas.toggle');

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard')->middleware('admin');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
