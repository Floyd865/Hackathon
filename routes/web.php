<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EcoleController;
use App\Http\Controllers\EnfantController;
use Illuminate\Support\Facades\Route;

// Page d'accueil -> Carte des écoles (PUBLIC - accessible à tous)
Route::get('/', [EcoleController::class, 'index'])->name('home');

// Routes publiques des écoles (accessible à tous)
Route::prefix('ecoles')->name('ecoles.')->group(function () {
    Route::get('/', [EcoleController::class, 'index'])->name('index');
    Route::get('/{id}/menus', [EcoleController::class, 'showMenus'])->name('menus');
});

// API Routes (pour AJAX)
Route::prefix('api')->group(function () {
    Route::get('/ecoles', [EcoleController::class, 'getEcoles']);
    Route::get('/ecoles/{id}', [EcoleController::class, 'show']);
});

// Routes publiques de partage (pas besoin d'auth)
Route::get('/shared/{token}', [EnfantController::class, 'sharedMenus'])->name('children.shared-menus');

// Routes d'authentification
require __DIR__.'/auth.php';

// Routes protégées (nécessitent une connexion)
Route::middleware('auth')->group(function () {
    // Dashboard -> Redirige vers les enfants
    Route::get('/dashboard', function () {
        return redirect()->route('children.index');
    })->name('dashboard');

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Gestion des enfants
    Route::prefix('children')->name('children.')->group(function () {
        Route::get('/', [EnfantController::class, 'index'])->name('index');
        Route::get('/create', [EnfantController::class, 'create'])->name('create');
        Route::post('/', [EnfantController::class, 'store'])->name('store');
        Route::delete('/{child}', [EnfantController::class, 'destroy'])->name('destroy');
        
        // Menus hebdomadaires
        Route::get('/{child}/weekly', [EnfantController::class, 'weeklyMenus'])->name('weekly-menus');
            Route::get('/{child}/download-pdf', [EnfantController::class, 'downloadMenuPdf'])->name('download-pdf');
        
        // Partage de menus
        Route::post('/{child}/share', [EnfantController::class, 'shareMenus'])->name('share');
    });
});