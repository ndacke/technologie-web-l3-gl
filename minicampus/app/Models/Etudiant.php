<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $table ='etudiant';
    protected $primaryKey ='idEtudiant';
    public $timestamps = false;

    protected $fillable = ["matricue", "prenomEtudiant", "nomEtudiant", "emailEtudiant"];
}
