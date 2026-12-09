<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\WebsiteController;

// ==================================
// HALAMAN PILIHAN AKSES
// ==================================

Route::get('/', function () {
    return view('akses');
})->name('akses');

// ==================================
// LOGIN ADMIN
// ==================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// ==================================
// HALAMAN PENGUNJUNG (TANPA LOGIN)
// ==================================

Route::prefix('pengunjung')->name('pengunjung.')->group(function () {

    Route::get('/', function () {
        return redirect()->route('pengunjung.dashboard');
    });

    // DASHBOARD PENGUNJUNG
    Route::get('/dashboard', [WebsiteController::class, 'pengunjungDashboard'])
        ->name('dashboard');

    // DATA GURU PENGUNJUNG
    Route::get('/guru', [GuruController::class, 'pengunjung'])
        ->name('guru');

    // ABOUT PENGUNJUNG
    Route::get('/about', [WebsiteController::class, 'pengunjungAbout'])
        ->name('about');
});

// ==================================
// HALAMAN ADMIN (WAJIB LOGIN)
// ==================================

Route::middleware('auth')->group(function () {

    // DASHBOARD ADMIN
    Route::get('/dashboard', [WebsiteController::class, 'dashboard'])
        ->name('dashboard');

    // DATA GURU ADMIN
    Route::get('/guru', [GuruController::class, 'index'])
        ->name('guru');

    // TAMBAH GURU
    Route::get('/guru/tambah', [GuruController::class, 'create'])
        ->name('guru.create');

    Route::post('/guru', [GuruController::class, 'store'])
        ->name('guru.store');

    // EDIT GURU
    Route::get('/guru/{id}/edit', [GuruController::class, 'edit'])
        ->name('guru.edit');

    Route::put('/guru/{id}', [GuruController::class, 'update'])
        ->name('guru.update');

    // HAPUS GURU
    Route::delete('/guru/{id}', [GuruController::class, 'destroy'])
        ->name('guru.destroy');

    // ABOUT ADMIN
    Route::get('/about', [WebsiteController::class, 'about'])
        ->name('about');

    // EDIT DASHBOARD DAN ABOUT
    Route::get('/halaman/{halaman}/edit', [WebsiteController::class, 'edit'])
        ->name('halaman.edit');

    Route::put('/halaman/{halaman}', [WebsiteController::class, 'update'])
        ->name('halaman.update');

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});