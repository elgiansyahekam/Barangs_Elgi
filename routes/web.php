<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\PengambilanController;
use App\Http\Controllers\DetailPengambilanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Authentication routes
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login')->middleware('guest');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('guest');
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout')->middleware('auth');

Route::get('/register', [RegisteredUserController::class, 'create'])->name('register')->middleware('guest');
Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('guest');

// Dashboard route (protected with auth)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // SHARED ROUTES (Both admin and technician can access)
    Route::get('/barangs', [BarangController::class, 'index'])->name('barangs.index');
    Route::resource('detail-pengambilans', DetailPengambilanController::class);

    // ADMIN ONLY ROUTES
    Route::middleware('admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::get('/barangs/create', [BarangController::class, 'create'])->name('barangs.create');
        Route::post('/barangs', [BarangController::class, 'store'])->name('barangs.store');
        Route::get('/barangs/{barang}/edit', [BarangController::class, 'edit'])->name('barangs.edit');
        Route::put('/barangs/{barang}', [BarangController::class, 'update'])->name('barangs.update');
        Route::delete('/barangs/{barang}', [BarangController::class, 'destroy'])->name('barangs.destroy');
        Route::resource('barang-masuks', BarangMasukController::class);
        Route::resource('barang-keluars', BarangKeluarController::class);
        Route::get('/barang-keluars/{barangKeluar}/print', [BarangKeluarController::class, 'print'])->name('barang-keluars.print');
        Route::get('/pengambilans', [PengambilanController::class, 'index'])->name('pengambilans.index');
        Route::post('/pengambilans/{pengambilan}/approve', [PengambilanController::class, 'approve'])->name('pengambilans.approve');
        Route::post('/pengambilans/{pengambilan}/reject', [PengambilanController::class, 'reject'])->name('pengambilans.reject');
        Route::get('/reports/summary', [ReportController::class, 'summary'])->name('reports.summary');
        Route::get('/reports/barang-masuk', [ReportController::class, 'barangMasuk'])->name('reports.barang-masuk');
        Route::get('/reports/barang-keluar', [ReportController::class, 'barangKeluar'])->name('reports.barang-keluar');
    });

    // Shared show route after admin routes
    Route::get('/barangs/{barang}', [BarangController::class, 'show'])->name('barangs.show');

    // TECHNICIAN ONLY ROUTES
    Route::middleware('teknisi')->group(function () {
        Route::get('/pengambilans/create', [PengambilanController::class, 'create'])->name('pengambilans.create');
        Route::post('/pengambilans', [PengambilanController::class, 'store'])->name('pengambilans.store');
        Route::get('/pengambilans/history', [PengambilanController::class, 'history'])->name('pengambilans.history');
    });

    // Pengambilan show route after specific routes
    Route::get('/pengambilans/{pengambilan}', [PengambilanController::class, 'show'])->name('pengambilans.show');
});
