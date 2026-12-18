<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    //
    public  function getEtudiants(){
        $etudiants = Etudiant::orderBy('nomEtudiant')->get();
        return view('etudiants.liste', ['etudiants' => $etudiants, 'titre', 'liste des étudiants']);
    }
}
