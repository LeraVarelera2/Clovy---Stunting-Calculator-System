<?php

use App\Http\Controllers\BalitaController;
use App\Http\Controllers\PemeriksaanController;
use App\Http\Controllers\ProfileController;
use App\Services\StuntingDetectionService;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Route
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Balita
    |--------------------------------------------------------------------------
    */

    Route::resource('balitas', BalitaController::class);

    /*
    |--------------------------------------------------------------------------
    | Pemeriksaan
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/balitas/{balita}/pemeriksaans/create',
        [PemeriksaanController::class, 'create']
    )->name('pemeriksaans.create');

    Route::post(
        '/balitas/{balita}/pemeriksaans',
        [PemeriksaanController::class, 'store']
    )->name('pemeriksaans.store');

    Route::get(
        '/balitas/{balita}/pemeriksaans/{pemeriksaan}/edit',
        [PemeriksaanController::class, 'edit']
    )->name('pemeriksaans.edit');

    Route::put(
        '/balitas/{balita}/pemeriksaans/{pemeriksaan}',
        [PemeriksaanController::class, 'update']
    )->name('pemeriksaans.update');

    Route::delete(
        '/balitas/{balita}/pemeriksaans/{pemeriksaan}',
        [PemeriksaanController::class, 'destroy']
    )->name('pemeriksaans.destroy');

    /*
    |--------------------------------------------------------------------------
    | Admin Routes
    |--------------------------------------------------------------------------
    */

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
        Route::resource('balitas', \App\Http\Controllers\Admin\BalitaController::class);
        Route::resource('pemeriksaans', \App\Http\Controllers\Admin\PemeriksaanController::class);
    });
});

/*
|--------------------------------------------------------------------------
| Testing Stunting Detection
|--------------------------------------------------------------------------
*/

Route::get('/test-stunting', function () {

    $service = new StuntingDetectionService();

    $umur = $service->hitungUmurBulan(
        '2026-05-07',
        '2026-06-07'
    );

    $file = $service->tentukanFileWHO('P', $umur);

    $dataCSV = $service->bacaCSVWHO($file);

    $dataWHO = $service->cariDataWHO($dataCSV, $umur);

    /*
    |--------------------------------------------------------------------------
    | Test Tinggi Badan
    |--------------------------------------------------------------------------
    */

    $tinggiBadan = 50;

    $status = $service->tentukanStatus(
        $tinggiBadan,
        $dataWHO
    );

    return [
        'umur_bulan' => $umur,
        'file_who' => $file,
        'tinggi_badan' => $tinggiBadan,
        'status' => $status,
        'data_who' => $dataWHO,
    ];
});

require __DIR__ . '/auth.php';