<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Etudiant;

class Filiere extends Model
{
    protected $fillable = [
        'code',
        'nom',
        'description'
    ];

    public function etudiants()
    {
        return $this->hasMany(Etudiant::class);
    }
}