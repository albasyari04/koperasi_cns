<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\ProfilController;
use App\Http\Controllers\User\SimpananController;
use App\Http\Controllers\User\PinjamanController;

/*
|--------------------------------------------------------------------------
| User Routes
|--------------------------------------------------------------------------
|
| Here is where you can register user routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group with user middleware.
|
*/

// User Dashboard
Route::get('/user', [DashboardController::class, 'index'])->name('user.dashboard');
Route::get('/user/dashboard', [DashboardController::class, 'index'])->name('user.dashboard.index');
Route::get('/user/dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('user.dashboard.chart-data');

// User Profil
Route::prefix('user/profil')->name('user.profil.')->group(function () {
    Route::get('/', [ProfilController::class, 'index'])->name('index');
    Route::put('/', [ProfilController::class, 'update'])->name('update');
    Route::post('/photo', [ProfilController::class, 'updatePhoto'])->name('photo');
    Route::get('/activity-log', [ProfilController::class, 'activityLog'])->name('activity-log');
});

// User Simpanan
Route::prefix('user/simpanan')->name('user.simpanan.')->group(function () {
    Route::get('/', [SimpananController::class, 'index'])->name('index');
    Route::get('/create', [SimpananController::class, 'create'])->name('create');
    Route::post('/', [SimpananController::class, 'store'])->name('store');
    Route::get('/{simpanan}', [SimpananController::class, 'show'])->name('show');

    // Simpanan by jenis
    Route::get('/pokok', [SimpananController::class, 'pokok'])->name('pokok');
    Route::get('/wajib', [SimpananController::class, 'wajib'])->name('wajib');
    Route::get('/sukarela', [SimpananController::class, 'sukarela'])->name('sukarela');

    // Riwayat simpanan
    Route::get('/riwayat', [SimpananController::class, 'riwayat'])->name('riwayat');
});

// User Pinjaman
Route::prefix('user/pinjaman')->name('user.pinjaman.')->group(function () {
    Route::get('/', [PinjamanController::class, 'index'])->name('index');
    Route::get('/create', [PinjamanController::class, 'create'])->name('create');
    Route::post('/', [PinjamanController::class, 'store'])->name('store');
    Route::get('/{pinjaman}', [PinjamanController::class, 'show'])->name('show');
    Route::get('/{pinjaman}/angsuran', [PinjamanController::class, 'angsuran'])->name('angsuran');
    Route::get('/angsuran/{angsuran}/bayar', [PinjamanController::class, 'bayarAngsuran'])->name('bayar-angsuran');
    Route::post('/angsuran/{angsuran}/bayar', [PinjamanController::class, 'prosesBayarAngsuran'])->name('proses-bayar-angsuran');

    // Pinjaman by status
    Route::get('/pengajuan', [PinjamanController::class, 'pengajuan'])->name('pengajuan');
    Route::get('/aktif', [PinjamanController::class, 'aktif'])->name('aktif');
    Route::get('/riwayat', [PinjamanController::class, 'riwayat'])->name('riwayat');
});
