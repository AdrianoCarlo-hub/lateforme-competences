<?php

namespace Database\Seeders;

use App\Models\Annonce;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnonceSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        if ($users->isEmpty()) {
            // Créer un utilisateur par défaut si aucun n'existe
            $user = User::create([
                'name' => 'Test',
                'prenom' => 'User',
                'email' => 'test@test.com',
                'password' => bcrypt('password'),
                'ville' => 'Lyon',
            ]);
            $users = collect([$user]);
        }

        $types = ['offre', 'demande'];
        $titres = [
            'Cours de PHP avancé',
            'Aide pour projet Laravel',
            'Apprentissage de l\'anglais',
            'Cours de cuisine italienne',
            'Initiation à la photographie',
            'Séance de yoga en ligne',
            'Développement d\'API avec Laravel',
            'Révision de code JavaScript',
            'Atelier de design UI/UX',
            'Formation React pour débutants',
        ];

        foreach ($users as $user) {
            for ($i = 0; $i < 3; $i++) {
                $type = $types[array_rand($types)];
                $titre = $titres[array_rand($titres)] . ' ' . ($i + 1);
                Annonce::create([
                    'user_id' => $user->id,
                    'titre' => $titre,
                    'contenu' => "Ceci est une annonce de démonstration. Description détaillée de l'offre ou de la demande. N'hésitez pas à contacter l'auteur pour plus d'informations.",
                    'type' => $type,
                ]);
            }
        }
    }
}
