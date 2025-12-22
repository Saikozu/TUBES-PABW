<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuatLaporanController;

/*
|--------------------------------------------------------------------------
| DEFAULT
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| AUTH (LOGIN, REGISTER, LOGOUT)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| ROUTE SETELAH LOGIN
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // HOME
    Route::get('/home', fn () => view('home'))->name('home');

    // BUAT LAPORAN
    Route::get('/buatlaporan', [BuatLaporanController::class, 'form'])
        ->name('buatlaporan');

    Route::post('/buatlaporan', [BuatLaporanController::class, 'simpan'])
        ->name('buatlaporan.simpan');

    // LAPORAN SAYA (PER USER)
    Route::get('/laporansaya', [BuatLaporanController::class, 'index'])
        ->name('laporansaya');

    // HALAMAN LAIN
    Route::get('/notifikasi', fn () => view('notifikasi'));
    Route::get('/rasiopelaporan', fn () => view('rasiopelaporan'));
    Route::get('/kotaktinjauan', fn () => view('kotaktinjauan'));

});
