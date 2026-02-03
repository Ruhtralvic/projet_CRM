<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\User;

class ClientSeeder extends Seeder
{
    public function run()
    {
        // On prend un propriétaire par défaut
        $user = User::first(); // suppose que UserSeeder a déjà créé au moins 1 user

        Client::insert([
            [
                'user_id'         => $user->id,
                'name'            => 'Jean Dupont',
                'company'         => 'ACME SAS',
                'email'           => 'contact@acme.com',
                'phone'           => '+33 6 11 22 33 44',
                'sector'          => 'SaaS',
                'origin'          => 'LinkedIn',
                'estimated_budget'=> 2500,
                'internal_notes'  => 'Client chaud, intéressé par une refonte de site',
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'user_id'         => $user->id,
                'name'            => 'Marie Leroy',
                'company'         => 'Leroy Consulting',
                'email'           => 'marie@leroyconsulting.fr',
                'phone'           => '+33 7 55 44 33 22',
                'sector'          => 'Conseil',
                'origin'          => 'Bouche-à-oreille',
                'estimated_budget'=> 4000,
                'internal_notes'  => 'Demande un devis avant fin du mois',
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'user_id'         => $user->id,
                'name'            => 'Kevin Martin',
                'company'         => 'KM Sports',
                'email'           => 'kmartin@sport.com',
                'phone'           => '+33 6 88 99 00 11',
                'sector'          => 'Sport',
                'origin'          => 'Site web',
                'estimated_budget'=> 1500,
                'internal_notes'  => 'Projet encore flou',
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
        ]);
    }
}
