<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index']);

///Route untuk barang
Route::get('/barang', [App\Http\Controllers\BarangController::class, 'index']);
Route::get('/barang/cetak', [App\Http\Controllers\BarangController::class, 'cetak']);
Route::get('/barang/create', [App\Http\Controllers\BarangController::class, 'create']);
Route::post('/barang', [App\Http\Controllers\BarangController::class, 'store']);
Route::get('/barang/{id}/edit', [App\Http\Controllers\BarangController::class, 'edit']);
Route::put('/barang/{id}', [App\Http\Controllers\BarangController::class, 'update']);
Route::delete('/barang/{id}', [App\Http\Controllers\BarangController::class, 'destroy']);

///Route untuk barang masuk
Route::get('/barangmsk', [App\Http\Controllers\BarangmskController::class, 'index']);
Route::get('/barangmsk/cetak', [App\Http\Controllers\BarangmskController::class, 'cetak']);
Route::get('/barangmsk/create', [App\Http\Controllers\BarangmskController::class, 'create']);
Route::post('/barangmsk', [App\Http\Controllers\BarangmskController::class, 'store']);
Route::get('/barangmsk/{id}/edit', [App\Http\Controllers\BarangmskController::class, 'edit']);
Route::put('/barangmsk/{id}', [App\Http\Controllers\BarangmskController::class, 'update']);
Route::delete('/barangmsk/{id}', [App\Http\Controllers\BarangmskController::class, 'destroy']);

///Route untuk barang keluar
Route::get('/barangklr', [App\Http\Controllers\BarangklrController::class, 'index']);
Route::get('/barangklr/cetak', [App\Http\Controllers\BarangklrController::class, 'cetak']);
Route::get('/barangklr/create', [App\Http\Controllers\BarangklrController::class, 'create']);
Route::post('/barangklr', [App\Http\Controllers\BarangklrController::class, 'store']);
Route::get('/barangklr/{id}/edit', [App\Http\Controllers\BarangklrController::class, 'edit']);
Route::put('/barangklr/{id}', [App\Http\Controllers\BarangklrController::class, 'update']);
Route::delete('/barangklr/{id}', [App\Http\Controllers\BarangklrController::class, 'destroy']);
