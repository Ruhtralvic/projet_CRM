<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Deal;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            // 1) 10 clients pour cet utilisateur
            $clients = Client::factory()
                ->count(10)
                ->create([
                    'user_id' => $user->id,
                ]);

            // 2) 5 à 8 deals répartis sur ces clients
            $dealCount = rand(5, 8);

            $deals = collect();

            for ($i = 0; $i < $dealCount; $i++) {
                $client = $clients->random();

                $deals->push(
                    Deal::factory()->create([
                        'user_id'   => $user->id,
                        'client_id' => $client->id,
                    ])
                );
            }

            // 3) 5 à 12 tâches (certaines liées à un client, d'autres non)
            $taskCount = rand(5, 12);

            for ($i = 0; $i < $taskCount; $i++) {
                $clientId = $this->fakerClientIdOrNull($clients);

                Task::factory()->create([
                    'user_id'   => $user->id,
                    'client_id' => $clientId,
                ]);
            }
        }
    }

    /**
     * Renvoie aléatoirement un id de client ou null (pour avoir aussi des tâches générales).
     */
    protected function fakerClientIdOrNull($clients)
    {
        // ~70% de tâches liées à un client, 30% sans client
        if ($clients->isEmpty() || rand(1, 10) <= 3) {
            return null;
        }

        return $clients->random()->id;
    }
}
