<?php

use App\Http\Controllers\Admin\AkunController as AdminAkunController;
use App\Http\Controllers\Peserta\AbsensiController;
use App\Http\Controllers\Peserta\PengajuanController;
use App\Http\Controllers\Pic\AbsensiController as PicAbsensiController;
use App\Http\Controllers\Pic\DashboardController as PicDashboardController;
use App\Http\Controllers\Pic\PengajuanController as PicPengajuanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GantiPasswordController;
use App\Http\Middleware\PastikanAkunValid;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

Route::get('/', function () {
    return view('auth/login');
});

Route::middleware(['auth', PastikanAkunValid::class])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        Route::get('/ganti-password', [GantiPasswordController::class, 'edit'])->name('akun.password.edit');
    Route::post('/ganti-password', [GantiPasswordController::class, 'update'])->name('akun.password.update');

    Route::redirect('/dashboard/Peserta_Magang', '/peserta/absensi');
    Route::redirect('/dashboard/PIC', '/pic/dashboard');
    Route::redirect('/dashboard/Admin', '/admin/dashboard');

    Route::prefix('peserta')->name('peserta.')->group(function () {
        Route::get('absensi', [AbsensiController::class, 'index'])->name('absensi.index');
        Route::post('absensi/masuk', [AbsensiController::class, 'masuk'])->name('absensi.masuk');
        Route::post('absensi/pulang', [AbsensiController::class, 'pulang'])->name('absensi.pulang');

        Route::get('pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
        Route::post('pengajuan', [PengajuanController::class, 'store'])->name('pengajuan.store');
    });

    Route::prefix('pic')->name('pic.')->group(function () {
        Route::get('dashboard', [PicDashboardController::class, 'index'])->name('dashboard');
        Route::get('absensi', [PicAbsensiController::class, 'index'])->name('absensi.index');
        Route::post('absensi/{absensi}/batalkan', [PicAbsensiController::class, 'batalkan'])->name('absensi.batalkan');

        Route::get('pengajuan', [PicPengajuanController::class, 'index'])->name('pengajuan.index');
        Route::post('pengajuan/{pengajuan}/setujui', [PicPengajuanController::class, 'setujui'])->name('pengajuan.setujui');
        Route::post('pengajuan/{pengajuan}/tolak', [PicPengajuanController::class, 'tolak'])->name('pengajuan.tolak');
    });

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('akun', [AdminAkunController::class, 'index'])->name('akun.index');
        Route::get('akun/tambah', [AdminAkunController::class, 'create'])->name('akun.create');
        Route::post('akun', [AdminAkunController::class, 'store'])->name('akun.store');
        Route::post('akun/{user}/status', [AdminAkunController::class, 'ubahStatus'])->name('akun.status');
        Route::post('akun/{user}/reset-password', [AdminAkunController::class, 'resetPassword'])->name('akun.reset');
                Route::get('laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/unduh', [AdminLaporanController::class, 'unduh'])->name('laporan.unduh');
    });
});

require __DIR__.'/auth.php';