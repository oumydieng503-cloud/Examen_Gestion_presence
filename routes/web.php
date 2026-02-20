<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ClasseController;
use App\Http\Controllers\Admin\MatiereController;
use App\Http\Controllers\Admin\PresenceController;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\EtudiantController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTHENTIFIÉ
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard commun
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('classes', ClasseController::class);
        Route::resource('matieres', MatiereController::class);
        Route::resource('presences', PresenceController::class);

        Route::post(
            '/admin/matiere/affecter',
            [MatiereController::class, 'affecterEnseignant']
        )->name('matiere.affecter');

    });

    /*
    |--------------------------------------------------------------------------
    | ENSEIGNANT
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:enseignant')->group(function () {

        Route::get(
            '/enseignant/classes',
            [EnseignantController::class, 'classes']
        )->name('enseignant.classes');

        Route::get(
            '/enseignant/classe/{id}',
            [EnseignantController::class, 'etudiants']
        )->name('enseignant.etudiants');

        Route::get(
            '/enseignant/classe/{id}/presence',
            [EnseignantController::class, 'formPresence']
        )->name('enseignant.presence.form');

        Route::post(
            '/enseignant/presence/store',
            [EnseignantController::class, 'storePresence']
        )->name('enseignant.presence.store');

        Route::get(
            '/enseignant/historique',
            [EnseignantController::class, 'historique']
        )->name('enseignant.historique');

        Route::get(
            '/enseignant/export/{date}/{matiere}',
            [EnseignantController::class, 'exportAbsents']
        )->name('enseignant.export');

    });

    /*
    |--------------------------------------------------------------------------
    | ETUDIANT
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:etudiant')->group(function () {

        Route::get(
            '/etudiant/presences',
            [EtudiantController::class, 'presences']
        )->name('student.presences');

    });

});

/*
|--------------------------------------------------------------------------
| Breeze
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
