<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Setting\JpAstorController;
use App\Http\Controllers\Setting\JpAspriController;
use App\Http\Controllers\Setting\UserController;
use App\Http\Controllers\Setting\JrpAsdirController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    Route::get('/dashboard/download-report', [DashboardController::class, 'downloadReport'])->name('dashboard.download.report');
    Route::get('/dashboard/download/{source}/{id}', [DashboardController::class, 'downloadSingle'])->name('dashboard.download.single');

    Route::get('/jp-astor', function () {
        return view('jp-astor.index');
    })->name('jp-astor.index');

    Route::get('/jp-astor/perhitungan', [JpAstorController::class, 'create'])
        ->name('jp-astor.perhitungan');

    Route::post('/jp-astor/perhitungan/calculate', [JpAstorController::class, 'calculate'])
        ->name('jp-astor.perhitungan.calculate');

    Route::post('/jp-astor/perhitungan', [JpAstorController::class, 'store'])
        ->name('jp-astor.perhitungan.store');

    Route::get('/jp-astor/kelola', function () {
        return view('jp-astor.kelola');
    })->name('jp-astor.kelola');

    Route::prefix('jp-astor/kelola-premi')->name('jp-astor.kelola-premi.')->group(function () {
        Route::get('/', [JpAstorController::class, 'index'])->name('index');
        Route::get('/export-pdf', [JpAstorController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/{jpAstorQuotation}', [JpAstorController::class, 'show'])->name('show');
        Route::get('/{jpAstorQuotation}/edit', [JpAstorController::class, 'edit'])->name('edit');
        Route::put('/{jpAstorQuotation}', [JpAstorController::class, 'update'])->name('update');
        Route::delete('/{jpAstorQuotation}', [JpAstorController::class, 'destroy'])->name('destroy');
        Route::get('/{jpAstorQuotation}/download-pdf', [JpAstorController::class, 'downloadPdf'])->name('download-pdf');
    });

    Route::prefix('jrp-asdir')->name('jrp-asdir.')->group(function () {
        Route::get('/', function () {
            return view('jrp-asdir.index');
        })->name('index');

        Route::get('/perhitungan', [JrpAsdirController::class, 'create'])->name('perhitungan');
        Route::post('/calculate', [JrpAsdirController::class, 'calculate'])->name('calculate');
        Route::post('/save', [JrpAsdirController::class, 'store'])->name('save');

        Route::prefix('premi')->name('premi.')->group(function () {
            Route::get('/', [JrpAsdirController::class, 'index'])->name('index');
            Route::get('/export-pdf', [JrpAsdirController::class, 'exportPdf'])->name('export-pdf');

            Route::get('/{jrpAsdirQuotation}', [JrpAsdirController::class, 'show'])->name('show');
            Route::get('/{jrpAsdirQuotation}/edit', [JrpAsdirController::class, 'edit'])->name('edit');
            Route::put('/{jrpAsdirQuotation}', [JrpAsdirController::class, 'update'])->name('update');
            Route::delete('/{jrpAsdirQuotation}', [JrpAsdirController::class, 'destroy'])->name('destroy');
            Route::get('/{jrpAsdirQuotation}/download-pdf', [JrpAsdirController::class, 'downloadPdf'])->name('download-pdf');
        });
    });

    Route::get('/jp-aspriplus', function () {
        return view('jp-aspriplus.index');
    })->name('jp-aspriplus.index');

    Route::prefix('jp-aspriplus')->name('jp-aspriplus.')->group(function () {
        Route::get('/perhitungan', [JpAspriController::class, 'create'])->name('perhitungan');
        Route::post('/calculate', [JpAspriController::class, 'calculate'])->name('calculate');
        Route::post('/save', [JpAspriController::class, 'store'])->name('save');

        Route::get('/premi', [JpAspriController::class, 'manage'])->name('premi.index');
        Route::get('/premi/{jpAspriQuotation}', [JpAspriController::class, 'show'])->name('kelola-premi.show');
        Route::get('/premi/{jpAspriQuotation}/edit', [JpAspriController::class, 'edit'])->name('kelola-premi.edit');
        Route::put('/premi/{jpAspriQuotation}', [JpAspriController::class, 'update'])->name('kelola-premi.update');
        Route::delete('/premi/{jpAspriQuotation}', [JpAspriController::class, 'destroy'])->name('kelola-premi.destroy');
        Route::get('/kelola-premi', [JpAspriController::class, 'manage'])->name('kelola-premi.index');
        Route::get('/kelola-premi/export-pdf', [JpAspriController::class, 'exportPdf'])->name('kelola-premi.export-pdf');
        Route::get('/kelola-premi/{jpAspriplusQuotation}/download-pdf', [JpAspriController::class, 'downloadPdf'])->name('kelola-premi.download-pdf');
    });

    Route::get('/setting', function () {
        return view('setting.index');
    })->name('setting.index');

    Route::get('/setting/panduan', function () {
        return view('setting.panduan');
    })->name('panduan.index');

    Route::middleware('role:admin')->group(function () {
        Route::get('/setting/users', [UserController::class, 'index'])->name('setting.users.index');
        Route::get('/setting/users/create', [UserController::class, 'create'])->name('setting.users.create');
        Route::post('/setting/users', [UserController::class, 'store'])->name('setting.users.store');
        Route::get('/setting/users/{user}/edit', [UserController::class, 'edit'])->name('setting.users.edit');
        Route::put('/setting/users/{user}', [UserController::class, 'update'])->name('setting.users.update');
        Route::delete('/setting/users/{user}', [UserController::class, 'destroy'])->name('setting.users.destroy');
        Route::get('/setting/users/{user}/password', [UserController::class, 'changePassword'])->name('setting.users.password');
        Route::put('/setting/users/{user}/password', [UserController::class, 'updatePassword'])->name('setting.users.password.update');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';