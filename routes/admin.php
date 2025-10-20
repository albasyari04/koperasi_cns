<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\SimpananController;
use App\Http\Controllers\Admin\PinjamanController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PengaturanController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register admin routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group with admin middleware.
|
*/

// Admin Dashboard
Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');
Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard.index');
Route::get('/admin/dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('admin.dashboard.chart-data');

// Admin Anggota Management
Route::prefix('admin/anggota')->name('admin.anggota.')->group(function () {
    Route::get('/', [AnggotaController::class, 'index'])->name('index');
    Route::get('/create', [AnggotaController::class, 'create'])->name('create');
    Route::post('/', [AnggotaController::class, 'store'])->name('store');
    Route::get('/{anggota}', [AnggotaController::class, 'show'])->name('show');
    Route::get('/{anggota}/edit', [AnggotaController::class, 'edit'])->name('edit');
    Route::put('/{anggota}', [AnggotaController::class, 'update'])->name('update');
    Route::delete('/{anggota}', [AnggotaController::class, 'destroy'])->name('destroy');
    Route::patch('/{anggota}/activate', [AnggotaController::class, 'activate'])->name('activate');
});

// Admin Simpanan Management
Route::prefix('admin/simpanan')->name('admin.simpanan.')->group(function () {
    Route::get('/', [SimpananController::class, 'index'])->name('index');
    Route::get('/create', [SimpananController::class, 'create'])->name('create');
    Route::post('/', [SimpananController::class, 'store'])->name('store');
    Route::get('/{simpanan}', [SimpananController::class, 'show'])->name('show');
    Route::get('/verifikasi', [SimpananController::class, 'verifikasi'])->name('verifikasi');
    Route::patch('/{simpanan}/approve', [SimpananController::class, 'approve'])->name('approve');
    Route::patch('/{simpanan}/reject', [SimpananController::class, 'reject'])->name('reject');

    // Simpanan by jenis
    Route::get('/pokok', [SimpananController::class, 'pokok'])->name('pokok');
    Route::get('/wajib', [SimpananController::class, 'wajib'])->name('wajib');
    Route::get('/sukarela', [SimpananController::class, 'sukarela'])->name('sukarela');

    // Laporan simpanan
    Route::get('/laporan', [SimpananController::class, 'laporan'])->name('laporan');
});

// Admin Pinjaman Management
Route::prefix('admin/pinjaman')->name('admin.pinjaman.')->group(function () {
    Route::get('/', [PinjamanController::class, 'index'])->name('index');
    Route::get('/create', [PinjamanController::class, 'create'])->name('create');
    Route::post('/', [PinjamanController::class, 'store'])->name('store');
    Route::get('/{pinjaman}', [PinjamanController::class, 'show'])->name('show');
    Route::get('/pengajuan', [PinjamanController::class, 'pengajuan'])->name('pengajuan');
    Route::patch('/{pinjaman}/approve', [PinjamanController::class, 'approve'])->name('approve');
    Route::patch('/{pinjaman}/reject', [PinjamanController::class, 'reject'])->name('reject');
    Route::get('/{pinjaman}/angsuran', [PinjamanController::class, 'angsuran'])->name('angsuran');
    Route::patch('/angsuran/{angsuran}/bayar', [PinjamanController::class, 'bayarAngsuran'])->name('bayar-angsuran');
    Route::get('/menunggak', [PinjamanController::class, 'menunggak'])->name('menunggak');

    // Laporan pinjaman
    Route::get('/laporan', [PinjamanController::class, 'laporan'])->name('laporan');
});

// Admin Transaksi Management
Route::prefix('admin/transaksi')->name('admin.transaksi.')->group(function () {
    Route::get('/', [TransaksiController::class, 'index'])->name('index');
    Route::get('/create', [TransaksiController::class, 'create'])->name('create');
    Route::post('/', [TransaksiController::class, 'store'])->name('store');
    Route::get('/{transaksi}', [TransaksiController::class, 'show'])->name('show');

    // Transaksi by jenis
    Route::get('/pemasukan', [TransaksiController::class, 'pemasukan'])->name('pemasukan');
    Route::get('/pengeluaran', [TransaksiController::class, 'pengeluaran'])->name('pengeluaran');

    // Buku kas
    Route::get('/buku-kas', [TransaksiController::class, 'bukuKas'])->name('buku-kas');
    Route::get('/rekap-harian', [TransaksiController::class, 'rekapHarian'])->name('rekap-harian');
});

// Admin Laporan
Route::prefix('admin/laporan')->name('admin.laporan.')->group(function () {
    Route::get('/', [LaporanController::class, 'index'])->name('index');
    Route::get('/simpanan', [LaporanController::class, 'simpanan'])->name('simpanan');
    Route::get('/pinjaman', [LaporanController::class, 'pinjaman'])->name('pinjaman');
    Route::get('/kas', [LaporanController::class, 'kas'])->name('kas');
    Route::get('/laba-rugi', [LaporanController::class, 'labaRugi'])->name('laba-rugi');
    Route::get('/neraca', [LaporanController::class, 'neraca'])->name('neraca');

    // Cetak laporan
    Route::get('/simpanan/cetak', [LaporanController::class, 'cetakSimpanan'])->name('cetak.simpanan');
    Route::get('/pinjaman/cetak', [LaporanController::class, 'cetakPinjaman'])->name('cetak.pinjaman');
});

// Admin Pengaturan
Route::prefix('admin/pengaturan')->name('admin.pengaturan.')->group(function () {
    Route::get('/', [PengaturanController::class, 'index'])->name('index');
    Route::post('/update', [PengaturanController::class, 'update'])->name('update');

    // Pengaturan spesifik
    Route::get('/profil', [PengaturanController::class, 'profil'])->name('profil');
    Route::get('/tahun-buku', [PengaturanController::class, 'tahunBuku'])->name('tahun-buku');
    Route::get('/bunga', [PengaturanController::class, 'bunga'])->name('bunga');

    // User management
    Route::get('/user', [PengaturanController::class, 'user'])->name('user');
    Route::post('/user', [PengaturanController::class, 'storeUser'])->name('user.store');
    Route::put('/user/{user}', [PengaturanController::class, 'updateUser'])->name('user.update');

    // Role management
    Route::get('/role', [PengaturanController::class, 'role'])->name('role');
    Route::post('/role', [PengaturanController::class, 'storeRole'])->name('role.store');

    // Activity log
    Route::get('/activity-log', [PengaturanController::class, 'activityLog'])->name('activity-log');

    // Backup
    Route::get('/backup', [PengaturanController::class, 'backup'])->name('backup');
    Route::post('/backup/create', [PengaturanController::class, 'createBackup'])->name('backup.create');
    Route::get('/backup/{backup}/download', [PengaturanController::class, 'downloadBackup'])->name('backup.download');
    Route::post('/backup/{backup}/restore', [PengaturanController::class, 'restoreBackup'])->name('backup.restore');
    Route::delete('/backup/{backup}', [PengaturanController::class, 'deleteBackup'])->name('backup.destroy');
});
