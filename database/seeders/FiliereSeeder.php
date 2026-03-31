<?php

namespace Database\Seeders;

use App\Models\Filiere;
use Illuminate\Database\Seeder;

class FiliereSeeder extends Seeder
{
    public function run(): void
    {
        Filiere::create([
            'code' => 'INFO',
            'nom' => 'INFORMATIQUE',
            'description' => 'FILIERE INFORMATIQUE'
        ]);

        Filiere::create([
            'code' => 'ECON',
            'nom' => 'ECONOMIE',
            'description' => 'FILIERE ECONOMIE'
        ]);
    }
}
