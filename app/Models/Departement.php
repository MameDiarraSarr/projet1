<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departement extends Model
{
     protected $fillable = [
        "nom",
        "domaine",
        "etablissement_id"
    ];

    public function filieres()
    {
        return $this->hasMany(Filiere::class);
    }

    public function departements()
    {
        return $this->belongsTo(Etablissement::class);
    }
}
