<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\Client;
use App\Models\User;

class TaskSeeder extends Seeder
{
    public function run()
    {
        $user = User::first();
        $clients = Client::all();

        Task::create([
            'client_id' => $clients[0]->id,
            'user_id' => $user->id,
            'title' => 'Relancer ACME pour validation du devis',
            'description' => 'Appeler Jean Dupont avant 17h.',
            'due_at' => now()->addDays(1),
            'status' => 'pending',
        ]);

        Task::create([
            'client_id' => $clients[1]->id,
            'user_id' => $user->id,
            'title' => 'Préparer proposition commerciale pour Leroy',
            'description' => 'Envoyer slides + offre chiffrée',
            'due_at' => now()->addDays(3),
            'status' => 'pending',
        ]);

        Task::create([
            'client_id' => $clients[2]->id,
            'user_id' => $user->id,
            'title' => 'Clôturer deal KM Sports',
            'description' => 'Envoyer facture finale',
            'due_at' => now()->subDay(),
            'status' => 'done',
            'completed_at' => now()->subDay(),
        ]);
    }
}
