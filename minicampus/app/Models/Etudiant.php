<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $table ='etudiant';
    protected $primaryKey ='idEtudiant';
    public $timestamps = false;

    protected $fillable = ["matricule", "prenomEtudiant", "nomEtudiant", "emailEtudiant"];

    public static function generateMatricule(){
        //ETU-000
        $last = Etudiant::orderBy('matricule', 'desc')->value('matricule');
        //recuperer le dernier + 1
        $num = $last === null ? 1 : (int) substr($last, 4) + 1;
        return 'ETU-' . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}
