<?php

use App\Http\Controllers\AIController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\RedirectController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [RedirectController::class, 'index']);

// Connexion, inscription, déconnexion, mot de passe oublié (laravel/ui)
Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Le paramètre s'appelle {objectif} pour correspondre au type Objectif des méthodes du contrôleur
    Route::resource('goals', GoalController::class)->parameters(['goals' => 'objectif']);

    Route::post('/goals/{objectif}/steps', [GoalController::class, 'addStep'])->name('goals.steps.store');
    Route::post('/steps/{etape}/toggle', [GoalController::class, 'toggleStep'])->name('steps.toggle');
    Route::delete('/steps/{etape}', [GoalController::class, 'destroyStep'])->name('steps.destroy');

    Route::get('/map', [MapController::class, 'index'])->name('map.index');
    Route::get('/map/geojson', [MapController::class, 'getGoalsGeoJson'])->name('map.geojson');

    Route::post('/ai/suggest-steps', [AIController::class, 'suggestSteps'])->name('ai.suggest-steps');
});
