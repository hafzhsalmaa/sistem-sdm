<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Hrd\AbsensiController;
use App\Http\Controllers\Hrd\DivisiController;
use App\Http\Controllers\Hrd\JabatanController;
use App\Http\Controllers\Hrd\KaryawanController;
use App\Http\Controllers\Hrd\PenilaianKinerjaController;
use App\Http\Controllers\Hrd\TurnoverController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Manajer\KaryawanController as ManajerKaryawanController;
use App\Http\Controllers\Manajer\PenilaianKinerjaController as ManajerPenilaianKinerjaController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'redirect'])->name('dashboard');

    Route::get('/pimpinan/dashboard', [DashboardController::class, 'pimpinan'])
        ->middleware('role:pimpinan')
        ->name('pimpinan.dashboard');

    Route::middleware('role:pimpinan')->prefix('pimpinan')->name('pimpinan.')->group(function (): void {
        Route::get('/laporan', [LaporanController::class, 'pimpinan'])->name('laporan');
        Route::get('/laporan/pdf', [LaporanController::class, 'exportPimpinan'])->name('laporan.pdf');
    });

    Route::middleware('role:manajer')->prefix('manajer')->name('manajer.')->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'manajer'])->name('dashboard');
        Route::get('/karyawan', [ManajerKaryawanController::class, 'index'])->name('karyawan.index');
        Route::resource('penilaian-kinerja', ManajerPenilaianKinerjaController::class)
            ->except(['show', 'destroy']);
        Route::get('/laporan', [LaporanController::class, 'manajer'])->name('laporan');
        Route::get('/laporan/pdf', [LaporanController::class, 'exportManajer'])->name('laporan.pdf');
    });

    Route::middleware('role:hrd')->prefix('hrd')->name('hrd.')->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'hrd'])->name('dashboard');
        Route::resources([
            'karyawan' => KaryawanController::class,
            'divisi' => DivisiController::class,
            'jabatan' => JabatanController::class,
            'absensi' => AbsensiController::class,
            'turnover' => TurnoverController::class,
        ]);
        Route::resource('penilaian-kinerja', PenilaianKinerjaController::class)->except('show');
        Route::get('/laporan', [LaporanController::class, 'hrd'])->name('laporan');
        Route::get('/laporan/pdf', [LaporanController::class, 'exportHrd'])->name('laporan.pdf');
    });
});
