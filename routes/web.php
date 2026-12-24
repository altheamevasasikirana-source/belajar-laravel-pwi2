<?php

use App\Http\Controllers\Plugit\PlugitAccountController;
use App\Http\Controllers\Plugit\PlugitAuthController;
use App\Http\Controllers\Plugit\PlugitCaseController;
use App\Http\Controllers\Plugit\PlugitDashboardController;
use App\Http\Controllers\Plugit\PlugitMaterialController;
use App\Http\Controllers\Plugit\PlugitPlayerController;
use Illuminate\Support\Facades\Route;

// Halaman utama: beranda pengenalan PLUG IT (bisa dilihat tanpa login)
Route::view('/', 'pages.plugit.home')->name('home');

// Panel Admin Game AR PLUG IT (terhubung ke database & REST API Unity)
Route::prefix('plugit')->name('plugit.')->group(function () {
    Route::get('/login', [PlugitAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [PlugitAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [PlugitAuthController::class, 'logout'])->name('logout');

    Route::middleware('plugit.admin')->group(function () {
        Route::get('/', [PlugitDashboardController::class, 'index'])->name('dashboard');

        Route::get('/akun', [PlugitAccountController::class, 'edit'])->name('account.edit');
        Route::put('/akun', [PlugitAccountController::class, 'update'])->middleware('throttle:6,1')->name('account.update');

        Route::get('/players', [PlugitPlayerController::class, 'index'])->name('players.index');
        Route::get('/players/{id}/riwayat', [PlugitPlayerController::class, 'riwayat'])->name('players.riwayat');
        Route::delete('/players/{id}', [PlugitPlayerController::class, 'destroyPlayer'])->name('players.destroy');
        Route::delete('/progress/{id}', [PlugitPlayerController::class, 'destroyProgress'])->name('progress.destroy');

        Route::get('/materials', [PlugitMaterialController::class, 'index'])->name('materials.index');
        Route::get('/materials/create', [PlugitMaterialController::class, 'create'])->name('materials.create');
        Route::post('/materials', [PlugitMaterialController::class, 'store'])->name('materials.store');
        Route::get('/materials/{id}/edit', [PlugitMaterialController::class, 'edit'])->name('materials.edit');
        Route::put('/materials/{id}', [PlugitMaterialController::class, 'update'])->name('materials.update');
        Route::delete('/materials/{id}', [PlugitMaterialController::class, 'destroy'])->name('materials.destroy');

        Route::get('/cases', [PlugitCaseController::class, 'index'])->name('cases.index');
        Route::get('/cases/create', [PlugitCaseController::class, 'create'])->name('cases.create');
        Route::post('/cases', [PlugitCaseController::class, 'store'])->name('cases.store');
        Route::get('/cases/{id}/edit', [PlugitCaseController::class, 'edit'])->name('cases.edit');
        Route::put('/cases/{id}', [PlugitCaseController::class, 'update'])->name('cases.update');
        Route::delete('/cases/{id}', [PlugitCaseController::class, 'destroy'])->name('cases.destroy');
    });
});
