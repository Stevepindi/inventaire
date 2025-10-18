<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\TypeMaterielController;
use App\Http\Controllers\EtatMaterielController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\MaterielController;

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
/* crud role */
Route::get('role', [RolesController::class, 'index']);
Route::post('/role/create', [RolesController::class, 'store']);
Route::put('role/edit/{classe}', [RolesController::class, 'update']);
Route::get('/role/{id}', [RolesController::class, 'show']);
Route::get('/role/delete/{id}', [RolesController::class, 'delete']);

/* crud Type Materiel */
Route::get('type', [TypeMaterielController::class, 'index']);
Route::post('/type/create', [TypeMaterielController::class, 'store']);
Route::put('type/edit/{classe}', [TypeMaterielController::class, 'update']);
Route::get('/type/{id}', [TypeMaterielController::class, 'show']);
Route::get('/type/delete/{id}', [TypeMaterielController::class, 'delete']);

/* crud Type Etat Materiel */
Route::get('etat', [EtatMaterielController::class, 'index']);
Route::post('/etat/create', [EtatMaterielController::class, 'store']);
Route::put('etat/edit/{classe}', [EtatMaterielController::class, 'update']);
Route::get('/etat/{id}', [EtatMaterielController::class, 'show']);
Route::get('/etat/delete/{id}', [EtatMaterielController::class, 'delete']);

/* crud Utilisateur */
Route::get('utilisateur', [UtilisateurController::class, 'index']);
Route::post('/utilisateur/create', [UtilisateurController::class, 'store']);
Route::put('utilisateur/edit/{classe}', [UtilisateurController::class, 'update']);
Route::get('/utilisateur/{id}', [UtilisateurController::class, 'show']);
Route::get('/utilisateur/delete/{id}', [UtilisateurController::class, 'delete']);

/* crud Materiel */
Route::get('materiel', [MaterielController::class, 'index']);
Route::post('/materiel/create', [MaterielController::class, 'store']);
Route::put('materiel/edit/{classe}', [MaterielController::class, 'update']);
Route::get('/materiel/{id}', [MaterielController::class, 'show']);
Route::get('/materiel/delete/{id}', [MaterielController::class, 'delete']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
