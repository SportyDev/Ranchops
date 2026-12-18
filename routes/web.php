<?php

use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\FinanzasController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\ProduccionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ReproduccionController;
use App\Http\Controllers\SaludController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check()
    ? redirect()->route('panel')
    : redirect()->route('login')
);

Route::middleware(['auth', 'verified'])->group(function () {
    // Panel principal
    Route::get('/panel', [PanelController::class, 'index'])->name('panel');

    // Inventario
    Route::get('/inventario', [InventarioController::class, 'index'])->name('inventario.index');

    Route::middleware('rol:admin,veterinario')->group(function () {
        Route::post('/inventario', [InventarioController::class, 'store'])->name('inventario.store');
        Route::put('/inventario/{animal}', [InventarioController::class, 'update'])->name('inventario.update');
    });

    Route::middleware('rol:admin')->group(function () {
        Route::delete('/inventario/{animal}', [InventarioController::class, 'destroy'])->name('inventario.destroy');
    });

    // Producción de leche
    Route::get('/produccion', [ProduccionController::class, 'index'])->name('produccion.index');

    Route::middleware('rol:admin,vaquero')->group(function () {
        Route::post('/produccion', [ProduccionController::class, 'store'])->name('produccion.store');
        Route::put('/produccion/{produccion}', [ProduccionController::class, 'update'])->name('produccion.update');
    });

    Route::middleware('rol:admin')->group(function () {
        Route::delete('/produccion/{produccion}', [ProduccionController::class, 'destroy'])->name('produccion.destroy');
    });

    // Salud y veterinaria
    Route::get('/salud', [SaludController::class, 'index'])->name('salud.index');

    Route::middleware('rol:admin,veterinario')->group(function () {
        Route::post('/salud', [SaludController::class, 'store'])->name('salud.store');
        Route::put('/salud/{salud}', [SaludController::class, 'update'])->name('salud.update');
        Route::delete('/salud/{salud}', [SaludController::class, 'destroy'])->name('salud.destroy');
    });

    // Reproducción
    Route::get('/reproduccion', [ReproduccionController::class, 'index'])->name('reproduccion.index');

    Route::middleware('rol:admin,veterinario')->group(function () {
        Route::post('/reproduccion', [ReproduccionController::class, 'store'])->name('reproduccion.store');
        Route::put('/reproduccion/{reproduccion}', [ReproduccionController::class, 'update'])->name('reproduccion.update');
        Route::delete('/reproduccion/{reproduccion}', [ReproduccionController::class, 'destroy'])->name('reproduccion.destroy');
    });

    // Reportes
    Route::middleware('rol:admin,veterinario')->group(function () {
        Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
        Route::get('/reportes/exportar/{categoria}', [ReporteController::class, 'exportarCsv'])->name('reportes.exportar');
        Route::get('/reportes/exportar/pdf/{categoria}', [ReporteController::class, 'exportarPdf'])->name('reportes.exportar_pdf');
        Route::post('/reportes/personalizado', [ReporteController::class, 'personalizado'])->name('reportes.personalizado');
    });

    // Finanzas y configuración
    Route::middleware('rol:admin')->group(function () {
        Route::get('/finanzas', [FinanzasController::class, 'index'])->name('finanzas.index');
        Route::post('/finanzas', [FinanzasController::class, 'store'])->name('finanzas.store');

        Route::get('/configuracion', [ConfiguracionController::class, 'index'])->name('configuracion.index');
        Route::post('/configuracion', [ConfiguracionController::class, 'store'])->name('configuracion.store');
        Route::put('/configuracion/{usuario}', [ConfiguracionController::class, 'update'])->name('configuracion.update');
        Route::delete('/configuracion/{usuario}', [ConfiguracionController::class, 'destroy'])->name('configuracion.destroy');
    });
});

// Perfil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
