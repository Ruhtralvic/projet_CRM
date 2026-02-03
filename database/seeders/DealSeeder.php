<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Deal;
use App\Models\Client;
use App\Models\User;

class DealSeeder extends Seeder
{
    public function run()
    {
        $user = User::first(); // propriétaire par défaut
        $clients = Client::all();

        Deal::create([
            'client_id' => $clients[0]->id,
            'user_id' => $user->id,
            'title' => 'Site vitrine ACME',
            'amount' => 3500,
            'stage' => 'lead',
            'status' => 'open',
            'notes' => 'Attendre validation du devis envoyé le 10 mars.',
        ]);

        Deal::create([
            'client_id' => $clients[1]->id,
            'user_id' => $user->id,
            'title' => 'Refonte complète Leroy Consulting',
            'amount' => 7200,
            'stage' => 'qualified',
            'status' => 'open',
            'notes' => 'Très bonne opportunité.',
        ]);

        Deal::create([
            'client_id' => $clients[2]->id,
            'user_id' => $user->id,
            'title' => 'Boutique en ligne KM Sports',
            'amount' => 5000,
            'stage' => 'proposal',
            'status' => 'closed',
            'closed_at' => now(),
            'notes' => 'Deal gagné !',
        ]);
    }
}
