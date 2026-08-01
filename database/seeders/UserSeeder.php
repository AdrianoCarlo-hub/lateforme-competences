<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Créer un utilisateur admin
        User::create([
            'name' => 'Admin',
            'prenom' => 'Super',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'ville' => 'Paris',
            'biographie' => 'Administrateur de la plateforme',
        ]);

        // Créer 10 utilisateurs aléatoires avec la factory (si elle existe)
        // User::factory(10)->create();
    }
}
