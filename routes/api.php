<?php

use App\Http\Controllers\Api\CategoryApiController;      // BARU
use App\Http\Controllers\Api\Plugit\AuthApiController;
use App\Http\Controllers\Api\Plugit\CaseApiController;
use App\Http\Controllers\Api\Plugit\MaterialApiController;
use App\Http\Controllers\Api\Plugit\ProgressApiController;
use App\Http\Controllers\Api\Plugit\ScanApiController;
use App\Http\Controllers\Api\ProductApiController;       // BARU
use Illuminate\Support\Facades\Route;

// Endpoint kesehatan REST API PLUG IT
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'REST API PLUG IT berhasil berjalan!',
    ], 200);
});

// Modul 13: CRUD REST API Produk dan Kategori (PWI2)
Route::apiResource('products', ProductApiController::class);      // BARU
Route::apiResource('categories', CategoryApiController::class);   // BARU

// Endpoint REST API Game AR PLUG IT (Unity <-> Laravel)
Route::prefix('plugit')->name('api.plugit.')->group(function () {
    Route::post('/register', [AuthApiController::class, 'register'])->name('register');
    Route::post('/quick-register', [AuthApiController::class, 'quickRegister'])->name('quick-register');
    Route::post('/login', [AuthApiController::class, 'login'])->name('login');

    Route::get('/materials', [MaterialApiController::class, 'index'])->name('materials.index');
    Route::get('/materials/{id}', [MaterialApiController::class, 'show'])->name('materials.show');
    Route::get('/cases', [CaseApiController::class, 'index'])->name('cases.index');
    Route::get('/cases/{codeOrId}', [CaseApiController::class, 'show'])->name('cases.show');

    Route::middleware('plugit.token')->group(function () {
        Route::get('/me', [AuthApiController::class, 'me'])->name('me');
        Route::post('/logout', [AuthApiController::class, 'logout'])->name('logout');
        Route::match(['put', 'patch'], '/me', [AuthApiController::class, 'update'])->name('me.update');
        Route::get('/progress', [ProgressApiController::class, 'index'])->name('progress.index');
        Route::post('/progress', [ProgressApiController::class, 'store'])->name('progress.store');
        Route::post('/scan', [ScanApiController::class, 'store'])->name('scan.store');
        Route::delete('/scan/{markerName}', [ScanApiController::class, 'destroy'])->name('scan.destroy');
    });
});
