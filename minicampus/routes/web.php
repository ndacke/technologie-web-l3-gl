<?php

use App\Http\Controllers\EtudiantController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/accueil', function () {
    return "BIENVENUE L3 GL";
});

//APPEL VIA CONTROLLER

//Liste des etudiants
Route::get('/etudiants', [EtudiantController::class, 'getEtudiants']);

//Ajout
//vers le formulaire de création
Route::get('/etudiants/create', [EtudiantController::class, 'create']);
//enregistrement d'un nouvel étudiant (creation)
Route::post('/etudiants', [EtudiantController::class, 'save']);

//UPDATE
//vers le formulaire de modification
Route::get('/etudiants/{id}/edit', [EtudiantController::class, 'edit']);
//enregistrement d'un etudiant existant(update)
Route::put('/etudiants/{id}', [EtudiantController::class, 'update']);

//SUPPRESSION
Route::delete('/etudiants/{id}', [EtudiantController::class, 'delete']);
