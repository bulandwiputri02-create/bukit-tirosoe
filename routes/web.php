<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegisterController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\WisataController;
use App\Http\Controllers\Admin\WahanaController;
use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\AreaCampingController;
use App\Http\Controllers\Admin\TendaController;
use App\Http\Controllers\Admin\GaleriWisataController;
use App\Http\Controllers\Admin\ReservasiController;


// ======================================
// PENDAFTARAN PENGUNJUNG
// ======================================

Route::get('/register', [RegisterController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.store');


// ======================================
// HALAMAN PUBLIK PENGUNJUNG
// ======================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/pencarian', [HomeController::class, 'pencarian'])
    ->name('pengunjung.pencarian');


// ======================================
// RESERVASI KHUSUS PENGUNJUNG LOGIN
// ======================================

Route::middleware(['auth', 'pengunjung'])->group(function () {

    // Form reservasi
    Route::get('/reservasi', [HomeController::class, 'createReservasi'])
        ->name('reservasi.create');

    // Simpan reservasi
    Route::post('/reservasi', [HomeController::class, 'storeReservasi'])
        ->name('reservasi.store');

    // Cek ketersediaan camping dan tenda
    Route::get('/cek-ketersediaan', [HomeController::class, 'cekKetersediaan'])
        ->name('reservasi.ketersediaan');

    // Halaman cek reservasi
    Route::get('/cek-reservasi', [HomeController::class, 'cekReservasi'])
        ->name('reservasi.cek');

    // Hasil cek reservasi
    Route::post('/cek-reservasi', [HomeController::class, 'hasilReservasi'])
        ->name('reservasi.hasil');

});


// ======================================
// LOGIN DAN LOGOUT
// ======================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ======================================
// HALAMAN ADMIN
// ======================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('/wisata', WisataController::class);

        Route::resource('/wahana', WahanaController::class);

        Route::resource('/fasilitas', FasilitasController::class);

        Route::resource('/area-camping', AreaCampingController::class);

        Route::resource('/tenda', TendaController::class);

        Route::resource('/galeri', GaleriWisataController::class);

        Route::resource('/reservasi', ReservasiController::class)
            ->except(['create', 'store']);

    });
