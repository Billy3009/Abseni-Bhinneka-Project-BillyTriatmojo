<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\SesiAbsensiController;
use App\Http\Controllers\AbsensiMuridController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PasswordResetController;

Route::redirect('/', '/login');


Route::get('/kepala-sekolah/dashboard', [KepalaSekolahController::class, 'dashboard'])
    ->middleware('role:kepala_sekolah,admin')
    ->name('kepsek.dashboard');

// ===== PUBLIK =====
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::get('/register', fn () => view('auth.register'))->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');

// ===== HARUS LOGIN =====
Route::middleware('auth')->group(function () {

    Route::post('/logout', function () {
        Auth::guard('web')->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Kamu berhasil logout.');
    })->name('logout');

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // ----- ADMIN + KEPALA SEKOLAH: lihat data & rekap -----
    Route::middleware('role:admin,kepala_sekolah')->group(function () {
        Route::get('/data-guru', [AdminController::class, 'dataGuru'])->name('data-guru');
        Route::get('/data-siswa', [AdminController::class, 'dataSiswa'])->name('data-siswa');
        Route::get('/rekap-absensi', [AdminController::class, 'rekapAbsensi'])->name('rekap-absensi');
        Route::get('/laporan-absensi', [LaporanController::class, 'index'])->name('laporan-absensi');
        Route::get('/laporan-absensi/pdf', [LaporanController::class, 'downloadPdf'])->name('laporan-absensi.pdf');
    });

    // ----- ADMIN SAJA: kelola akun -----
    Route::middleware('role:admin')->group(function () {
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/users/{user}/edit', [AdminController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminController::class, 'update'])->name('users.update');
        Route::post('/users/{id}/approve', [AdminController::class, 'approve'])->name('users.approve');
        Route::post('/users/{id}/reject', [AdminController::class, 'reject'])->name('users.reject');
        Route::delete('/users/{user}', [AdminController::class, 'destroy'])->name('users.destroy');
    });

    // ----- GURU -----
    Route::middleware('role:guru')->group(function () {
        // sesi absensi (URL tetap sama seperti sebelumnya)
        Route::post('/jadwal/{jadwal}/absensi/mulai', [SesiAbsensiController::class, 'mulai'])->name('absensi-guru.mulai');
        Route::post('/sesi-absensi/{sesi}/tutup', [SesiAbsensiController::class, 'tutup'])->name('absensi-guru.tutup');
        Route::get('/sesi-absensi/{sesi}/qr', [SesiAbsensiController::class, 'qr'])->name('absensi-guru.qr');

        Route::prefix('guru')->group(function () {
            Route::get('/dashboard', [GuruController::class, 'dashboard'])->name('guru.dashboard');

            Route::get('/jadwal', [AdminController::class, 'jadwalGuru'])->name('guru.jadwal');
            Route::get('/sesi-absensi', [AdminController::class, 'sesiGuru'])->name('guru.sesi');

            Route::get('/absen-kehadiran', [GuruController::class, 'absenDiri'])->name('guru.absen-diri');
            Route::post('/absen-kehadiran', [GuruController::class, 'simpanAbsenDiri'])->name('guru.absen-diri.store');

            Route::get('/sesi/{sesi}', [GuruController::class, 'sesiShow'])->name('guru.sesi.show');
            Route::get('/sesi/{sesi}/qr-token', [GuruController::class, 'qrToken'])->name('guru.sesi.qr-token');
            Route::post('/sesi/{sesi}/koreksi', [GuruController::class, 'koreksi'])->name('guru.sesi.koreksi');
            Route::post('/sesi/{sesi}/tandai-alpa', [GuruController::class, 'tandaiAlpa'])->name('guru.sesi.alpa');

            Route::get('/riwayat', [GuruController::class, 'riwayat'])->name('guru.riwayat');
        });
    });

    // ----- SISWA -----
    Route::middleware('role:siswa')->group(function () {
        Route::get('/scan-absensi/{token}', [AbsensiMuridController::class, 'scan'])->name('absensi.scan');

        Route::prefix('siswa')->group(function () {
            Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('siswa.dashboard');
            Route::get('/riwayat', [SiswaController::class, 'riwayat'])->name('siswa.riwayat');
            Route::get('/scan', [SiswaController::class, 'scan'])->name('siswa.scan');
        });
    });
});