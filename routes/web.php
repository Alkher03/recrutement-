<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\OfferController;

/*
|--------------------------------------------------------------------------
| Page d'accueil
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
})->name('home');

/*
|--------------------------------------------------------------------------
| Dashboard (auth + email vérifié)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Gestion du profil utilisateur
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Candidatures - PARTIE PUBLIQUE
|--------------------------------------------------------------------------
*/
Route::controller(ApplicationController::class)->group(function () {
    Route::get('/postuler', 'create')->name('applications.create');
    Route::post('/postuler', 'store')->name('applications.store');
    
    // ✅ ROUTE DE SUIVI
    Route::get('/suivi/{token}', 'tracking')->name('applications.tracking');
});

/*
|--------------------------------------------------------------------------
| Offres - PARTIE ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/offers', [OfferController::class, 'index'])->name('offers.index');
    Route::get('/offers/create', [OfferController::class, 'create'])->name('offers.create');
    Route::post('/offers', [OfferController::class, 'store'])->name('offers.store');
});

/*
|--------------------------------------------------------------------------
| Candidatures - PARTIE ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->group(function () {

    Route::get('/applications', [ApplicationController::class, 'index'])
        ->name('admin.applications.index');

    Route::get('/applications/{id}', [ApplicationController::class, 'show'])
        ->name('admin.applications.show');

    // ✅ ROUTE ACCEPT AVEC SUPPORT DES DONNÉES POST
    Route::post('/applications/{id}/accept', [ApplicationController::class, 'accept'])
        ->name('admin.applications.accept');

    Route::post('/applications/{id}/reject', [ApplicationController::class, 'reject'])
        ->name('admin.applications.reject');
});

/*
|--------------------------------------------------------------------------
| Admin Dashboard
|--------------------------------------------------------------------------
*/
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware('auth')->name('admin.dashboard');

/*
|--------------------------------------------------------------------------
| Test connexion MySQL
|--------------------------------------------------------------------------
*/
Route::get('/test-db', function () {
    try {
        \DB::connection()->getPdo();
        return "✅ Connecté à MySQL ! Base : " . \DB::connection()->getDatabaseName();
    } catch (\Exception $e) {
        return "❌ ERREUR : " . $e->getMessage();
    }
});


require __DIR__.'/auth.php';