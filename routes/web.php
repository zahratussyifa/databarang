<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataBarangController;
use App\Http\Controllers\AuthController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return redirect('/login');
});

// HALAMAN LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// halaman barang yang hanya bisa diakses jika sudah login
Route::middleware('auth')->group(function () {

// CRUD BARANG
Route::resource('barang', DataBarangController::class)->middleware('auth');
});

