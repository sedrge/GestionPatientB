<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\HopitalController;
use App\Http\Controllers\Api\MedecinController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\ConsultationController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


/*Début des Routes pour l'inscription et la connexion*/
Route::post('register', [RegisterController::class, 'register']);
Route::post('login', [LoginController::class, 'login']);

/*Fin des Routes pour l'inscription et la connexion*/

/*Début des Routes pour le crud des hôpitaux */
Route::apiResource('hopitaux', HopitalController::class);

/*Début des Routes pour le crud des Médecins */
Route::apiResource('medecins', MedecinController::class);

/*Début des Routes pour le crud des Patients */
Route::apiResource('patients', PatientController::class);

/*Début des Routes pour le crud des Consultations */
Route::apiResource('consultation', ConsultationController::class);
