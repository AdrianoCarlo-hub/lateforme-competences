<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompetenceSeeder extends Seeder
{
    public function run(): void
    {
        $competences = [
            ['nom' => 'PHP', 'description' => 'Langage de programmation web'],
            ['nom' => 'Laravel', 'description' => 'Framework PHP le plus populaire'],
            ['nom' => 'JavaScript', 'description' => 'Langage de programmation frontend'],
            ['nom' => 'React', 'description' => 'Bibliothèque JavaScript pour interfaces'],
            ['nom' => 'MySQL', 'description' => 'Système de gestion de bases de données'],
            ['nom' => 'HTML/CSS', 'description' => 'Langages de balisage et de style'],
            ['nom' => 'Anglais', 'description' => 'Langue anglaise'],
            ['nom' => 'Cuisine', 'description' => 'Art culinaire'],
            ['nom' => 'Photographie', 'description' => 'Art de la photographie'],
            ['nom' => 'Yoga', 'description' => 'Pratique corporelle et mentale'],
            ['nom' => 'Python', 'description' => 'Langage polyvalent'],
            ['nom' => 'Photoshop', 'description' => 'Retouche d\'images'],
        ];

        DB::table('competences')->insert($competences);
    }
}
