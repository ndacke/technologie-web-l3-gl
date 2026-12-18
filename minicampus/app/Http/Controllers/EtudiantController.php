<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    //GET : Liste tous les étudiants de la table étudiant
    public  function getEtudiants()
    {
        $etudiants = Etudiant::orderBy('nomEtudiant')->get();
        return view('etudiants.liste', [
            'etudiants' => $etudiants,
            'titre' => 'liste des étudiants'
        ]);
    }

    //GET : vers le formulaire d'ajout
    public function create()
    {
        $mat = Etudiant::generateMatricule();
        var_dump($mat);
        return view('etudiants.formulaire', [
            'titre' => "Ajout d'un étudiant",
            'urlRedirect' => url("/etudiants"),
            'etudiant' => new Etudiant()
        ]);
    }

    //POST : enregistrement d'un étudiant dans la bd
    public function save(Request $request)
    {
        //recupération des données (name) du formulaire (POST)
        $data = $request->only(['matricule', 'prenomEtudiant', 'nomEtudiant', 'emailEtudiant']);
        //save
        Etudiant::create($data);
        return redirect('/etudiants');
    }

    //GET : vers le formulaire d'edition
    public function edit($id)
    {
        //recuperation d'un étudiant
        $etudiant = Etudiant::find($id);

        return view('etudiants.formulaire', [
            'titre' => "Modification d'un étudiant",
            'etudiant' => $etudiant,
            'urlRedirect' => url("/etudiants/" . $etudiant->idEtudiant)
        ]);
    }


    //GET : vers le formulaire d'edition
    public function update(Request $request, $id)
    {
        //recuperation d'un étudiant
        $etudiant = Etudiant::find($id);
        //update
        $etudiant->update($request->only(['prenomEtudiant', 'nomEtudiant', 'emailEtudiant']));

        return redirect('/etudiants');
    }


    public function delete($id)
    {
        //supprimer un étudiant
        Etudiant::destroy($id);
        return redirect('/etudiants');
    }
}
