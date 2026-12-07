<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MahasiswaApiController;

// ============================================================
// LATIHAN MODUL 15: RESTFUL API DATA MAHASISWA
// ============================================================
Route::apiResource('mahasiswa', MahasiswaApiController::class);
