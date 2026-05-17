<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BalitaController;
use App\Http\Controllers\Api\PemeriksaanController;
use App\Http\Controllers\Api\DeteksiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Authentication Routes
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Protected Routes
Route::middleware('auth:api')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me', [AuthController::class, 'me']);

    // CRUD Balita API
    // GET /api/balita -> get all
    // POST /api/balita -> store
    // GET /api/balita/{id} -> show
    // PUT /api/balita/{id} -> update
    // DELETE /api/balita/{id} -> destroy
    Route::apiResource('balita', BalitaController::class);

    // CRUD Pemeriksaan API
    Route::apiResource('pemeriksaan', PemeriksaanController::class);

    // Deteksi Stunting (Standalone)
    Route::post('deteksi', [DeteksiController::class, 'deteksi']);
});
