<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// Halaman pengunjung
Route::get('/', [VisitController::class, 'home'])->name('home');
Route::get('/kunjungan/mahasiswa', [VisitController::class, 'studentForm'])->name('visit.student');
Route::get('/kunjungan/tamu', [VisitController::class, 'guestForm'])->name('visit.guest');
Route::post('/kunjungan', [VisitController::class, 'store'])->name('visit.store');
Route::get('/terima-kasih', [VisitController::class, 'success'])->name('visit.success');

// Alias login untuk middleware Laravel
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

// Halaman admin
Route::prefix('admin')->name('admin.')->group(function () {

    // Login dan logout
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Halaman setelah login
    Route::middleware(['role:admin,dosen'])->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/kunjungan', [DashboardController::class, 'visits'])->name('visits');

        Route::get('/kunjungan/{visit}', [DashboardController::class, 'show'])->name('visits.show');
        Route::get('/kunjungan/{visit}/cetak', [DashboardController::class, 'printDetail'])->name('visits.print-detail');

        Route::get('/laporan/cetak', [DashboardController::class, 'print'])->name('print');

        Route::delete('/kunjungan/{visit}', [DashboardController::class, 'destroy'])->name('visits.destroy');

    });
});
