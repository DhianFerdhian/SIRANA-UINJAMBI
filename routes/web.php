<?php

use Illuminate\Support\Facades\Route;

// Controller Publik
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicRuanganController;
use App\Http\Controllers\PublicBarangController;

// Controller User
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\PinjamRuanganController;
use App\Http\Controllers\User\PinjamBarangController;
use App\Http\Controllers\User\RiwayatController;
use App\Http\Controllers\User\ChatController;

// Controller Admin
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DataMasterController;
use App\Http\Controllers\Admin\KelolaUserController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\ChatController as AdminChatController;
use App\Http\Controllers\Admin\ProsesController;

// Controller API (session auth)
use App\Http\Controllers\Api\ChatController as ApiChatController;
use App\Http\Controllers\Api\StickerController as ApiStickerController;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/ruangan', [PublicRuanganController::class, 'index'])->name('ruangan');
Route::get('/barang', [PublicBarangController::class, 'index'])->name('barang');

/*
|--------------------------------------------------------------------------
| Auth Breeze (login, register, logout, dll)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Fallback /dashboard (redirect sesuai role)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->get('/dashboard', function () {
    $user = auth()->user();
    return $user->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('user.dashboard');
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| Route User (peminjam)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:peminjam'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/pinjam-ruangan', [PinjamRuanganController::class, 'create'])->name('pinjam.ruangan');
        Route::post('/pinjam-ruangan', [PinjamRuanganController::class, 'store'])->name('pinjam.ruangan.store');

        Route::get('/pinjam-barang', [PinjamBarangController::class, 'create'])->name('pinjam.barang');
        Route::post('/pinjam-barang', [PinjamBarangController::class, 'store'])->name('pinjam.barang.store');

        Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat');
        Route::get('/riwayat/batal/{id}', [RiwayatController::class, 'batal'])->name('riwayat.batal');

        Route::get('/chat', [ChatController::class, 'index'])->name('chat');
    });

/*
|--------------------------------------------------------------------------
| Route Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Data master ruangan & barang
        Route::get('/data-master', [DataMasterController::class, 'index'])->name('data_master');

        Route::post('/ruangan', [DataMasterController::class, 'storeRuangan'])->name('ruangan.store');
        Route::post('/ruangan/{id}', [DataMasterController::class, 'updateRuangan'])->name('ruangan.update');
        Route::delete('/ruangan/{id}', [DataMasterController::class, 'deleteRuangan'])->name('ruangan.delete');
        Route::get('/ruangan/toggle/{id}', [DataMasterController::class, 'toggleRuangan'])->name('ruangan.toggle');

        Route::post('/barang', [DataMasterController::class, 'storeBarang'])->name('barang.store');
        Route::post('/barang/{id}', [DataMasterController::class, 'updateBarang'])->name('barang.update');
        Route::delete('/barang/{id}', [DataMasterController::class, 'deleteBarang'])->name('barang.delete');

        // Kelola user
        Route::get('/kelola-user', [KelolaUserController::class, 'index'])->name('kelola_user');
        Route::get('/kelola-user/acc/{id}', [KelolaUserController::class, 'acc'])->name('kelola_user.acc');
        Route::get('/kelola-user/toggle/{id}', [KelolaUserController::class, 'toggle'])->name('kelola_user.toggle');
        Route::get('/kelola-user/hapus/{id}', [KelolaUserController::class, 'hapus'])->name('kelola_user.hapus');
        Route::post('/kelola-user/update/{id}', [KelolaUserController::class, 'update'])->name('kelola_user.update');

        // Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
        Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
        Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');

        // Chat admin
        Route::get('/chat', [AdminChatController::class, 'index'])->name('chat');

        // Proses peminjaman
        Route::get('/proses/acc/{id}', [ProsesController::class, 'acc'])->name('proses.acc');
        Route::get('/proses/tolak/{id}', [ProsesController::class, 'tolak'])->name('proses.tolak');
        Route::get('/proses/hapus/{id}', [ProsesController::class, 'hapus'])->name('proses.hapus');
        Route::get('/proses/kembali/{id}', [ProsesController::class, 'kembali'])->name('proses.kembali');

        // Form admin buat peminjaman
        Route::post('/dashboard/pinjam', [AdminDashboardController::class, 'storePeminjaman'])->name('dashboard.pinjam');

        // Edit peminjaman
        Route::get('/edit/{id}', [AdminDashboardController::class, 'edit'])->name('edit');
        Route::post('/edit/{id}', [AdminDashboardController::class, 'update'])->name('edit.update');
    });

/*
|--------------------------------------------------------------------------
| API Chat & Stiker (session auth, prefix /api)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('api')->group(function () {
    Route::get('/chat', [ApiChatController::class, 'index']);
    Route::post('/chat/kirim', [ApiChatController::class, 'store']);
    Route::post('/chat/hapus-pesan', [ApiChatController::class, 'destroyMessage']);
    Route::post('/chat/hapus-user', [ApiChatController::class, 'destroyAllForUser']);
    Route::get('/chat/unduh/{id}', [ApiChatController::class, 'download']);
    Route::get('/chat/stiker', [ApiStickerController::class, 'index']);
    Route::post('/chat/stiker', [ApiStickerController::class, 'store']);
    Route::post('/chat/stiker/hapus', [ApiStickerController::class, 'destroy']);
    Route::get('/notif', [ApiChatController::class, 'notifCount']);
});