<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Departement;
class Etablissement extends Model
{
     protected $fillable = [
        "nom"
    ];

    public function departements()
    {
        return $this->hasMany(Departement::class);
    }
}
