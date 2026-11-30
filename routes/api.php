<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MahasiswaApiController;
use App\Http\Controllers\Api\BukuApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// =========================================================================
// Pertemuan 15: Latihan RESTful API Data Mahasiswa
// Endpoint: http://127.0.0.1:8000/api/mahasiswa
// =========================================================================
Route::apiResource('mahasiswa', MahasiswaApiController::class);

// =========================================================================
// Pertemuan 15: Tugas RESTful API Katalog Buku E-Perpustakaan
// Endpoint: http://127.0.0.1:8000/api/buku
// =========================================================================
Route::apiResource('buku', BukuApiController::class);
