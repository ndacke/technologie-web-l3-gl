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
Route::get('/index', [EtudiantController::class, 'getEtudiants']);

