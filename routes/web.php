<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\LaporanController;

// AUTH
Auth::routes();

// Redirect /home ke dashboard
Route::get('/home', fn() => redirect('/dashboard'));

// DASHBOARD
Route::get('/dashboard', [HomeController::class, 'index'])
    ->name('dashboard')
    ->middleware('auth');

// MASTER DATA
Route::resource('books', BookController::class)->middleware('auth');
Route::resource('categories', CategoryController::class)->middleware('auth');

// TRANSAKSI
Route::resource('peminjamans', PeminjamanController::class)
    ->except(['show'])
    ->middleware('auth');

Route::post('peminjamans/{id}/kembali', [PeminjamanController::class, 'kembali'])
    ->name('peminjamans.kembali')
    ->middleware('auth');

Route::get('/transaksi', [TransaksiController::class, 'index'])
    ->name('transaksi.index')
    ->middleware('auth');

// PENGGUNA
Route::resource('anggota', AnggotaController::class)->middleware('auth');

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

Route::get('/rekap/peminjaman/{bulan}', [HomeController::class, 'rekapBulanan'])
    ->name('rekap.bulanan')
    ->middleware('auth');

    Route::get('/dashboard/rekap/{bulan}', [HomeController::class, 'rekapBulanan'])
    ->name('dashboard.rekap')
    ->middleware('auth');

// LAPORAN

Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/rekap/{periode}', [LaporanController::class, 'rekapDetail'])->name('laporan.rekap');
});

    
