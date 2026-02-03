<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Client;
use App\Models\Deal;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('fr_FR');

        /*
        |--------------------------------------------------------------------------
        | Utilisateur principal : Arthur
        |--------------------------------------------------------------------------
        */
        $user = User::firstOrCreate(
            ['email' => 'arthur.asselin07@gmail.com'],
            [
                'name'     => 'Arthur Asselin',
                'password' => Hash::make('12345678'),
            ]
        );

        // On peut vider les anciennes données de dev pour repartir propre
        Client::where('user_id', $user->id)->delete();
        Deal::where('user_id', $user->id)->delete();
        Task::where('user_id', $user->id)->delete();

        /*
        |--------------------------------------------------------------------------
        | Clients
        |--------------------------------------------------------------------------
        */
        $sectors = ['SaaS', 'Conseil', 'E-commerce', 'Immobilier', 'Formation', 'Artisanat'];
        $origins = ['LinkedIn', 'Recommandation', 'Site web', 'Email', 'Téléphone'];

        $clients = collect();

        foreach (range(1, 10) as $i) {
            $clients->push(
                Client::create([
                    'user_id'         => $user->id,
                    'name'            => $faker->name(),
                    'email'           => $faker->unique()->safeEmail(),
                    'phone'           => $faker->phoneNumber(),
                    'company'         => $faker->company(),
                    'sector'          => $faker->randomElement($sectors),
                    'origin'          => $faker->randomElement($origins),
                    'estimated_budget'=> $faker->numberBetween(1500, 15000),
                    'internal_notes'  => $faker->sentence(8),
                ])
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Deals (pipeline + deals fermés pour les stats)
        |--------------------------------------------------------------------------
        |
        | Étapes utilisées :
        | - lead         = Nouveau contact
        | - qualified    = Intéressé
        | - proposal     = Devis envoyé
        | - negotiation  = En discussion
        | - won          = Gagné
        | - lost         = Perdu
        |
        | status :
        | - open   = dans le pipeline
        | - closed = deal terminé (gagné ou perdu)
        |--------------------------------------------------------------------------
        */

        $now = Carbon::now();

        // Deals ouverts dans différentes étapes
        $openStages = ['lead', 'qualified', 'proposal', 'negotiation'];

        foreach ($openStages as $stage) {
            foreach (range(1, 2) as $i) {
                Deal::create([
                    'user_id'   => $user->id,
                    'client_id' => $clients->random()->id,
                    'title'     => ucfirst($faker->words(3, true)),
                    'amount'    => $faker->numberBetween(1000, 20000),
                    'stage'     => $stage,
                    'status'    => 'open',
                    'closed_at' => null,
                    'notes'     => $faker->sentence(10),
                ]);
            }
        }

        // Deals gagnés ce mois-ci (pour "Deals gagnés (mois)" + conversion)
        foreach (range(1, 3) as $i) {
            Deal::create([
                'user_id'   => $user->id,
                'client_id' => $clients->random()->id,
                'title'     => 'Projet gagné : ' . ucfirst($faker->words(2, true)),
                'amount'    => $faker->numberBetween(3000, 25000),
                'stage'     => 'won',
                'status'    => 'closed',
                'closed_at' => $now->copy()->subDays(rand(0, 20)), // ce mois-ci
                'notes'     => 'Deal signé et validé.',
            ]);
        }

        // Quelques deals perdus pour remplir la colonne "Perdu"
        foreach (range(1, 2) as $i) {
            Deal::create([
                'user_id'   => $user->id,
                'client_id' => $clients->random()->id,
                'title'     => 'Projet perdu : ' . ucfirst($faker->words(2, true)),
                'amount'    => $faker->numberBetween(2000, 15000),
                'stage'     => 'lost',
                'status'    => 'closed',
                // on peut les dater le mois dernier pour ne pas compter dans "gagnés du mois"
                'closed_at' => $now->copy()->subDays(rand(25, 50)),
                'notes'     => 'Projet non retenu / perdu face à un concurrent.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Tâches (productivité / stats)
        |--------------------------------------------------------------------------
        |
        | On crée :
        | - des tâches pour aujourd'hui
        | - des tâches à venir cette semaine
        | - des tâches en retard
        | - des tâches déjà terminées
        |--------------------------------------------------------------------------
        */

        // 2 tâches pour aujourd'hui
        foreach (range(1, 2) as $i) {
            Task::create([
                'user_id'     => $user->id,
                'client_id'   => $clients->random()->id,
                'title'       => 'Relance aujourd’hui #' . $i,
                'description' => 'Appel ou email de relance prévu aujourd’hui.',
                'due_at'      => $now->copy()->setHour(10 + $i)->setMinute(0),
                'status'      => 'pending',
                'completed_at'=> null,
            ]);
        }

        // 3 tâches cette semaine (futur proche)
        foreach (range(1, 3) as $i) {
            Task::create([
                'user_id'     => $user->id,
                'client_id'   => $clients->random()->id,
                'title'       => 'Suivi semaine #' . $i,
                'description' => 'Action planifiée dans la semaine.',
                'due_at'      => $now->copy()->addDays(rand(1, 5))->setHour(11)->setMinute(0),
                'status'      => 'pending',
                'completed_at'=> null,
            ]);
        }

        // 2 tâches en retard (due_at passé, status pending)
        foreach (range(1, 2) as $i) {
            Task::create([
                'user_id'     => $user->id,
                'client_id'   => $clients->random()->id,
                'title'       => 'Tâche en retard #' . $i,
                'description' => 'Action non réalisée à temps.',
                'due_at'      => $now->copy()->subDays(rand(1, 5))->setHour(9)->setMinute(0),
                'status'      => 'pending',
                'completed_at'=> null,
            ]);
        }

        // 3 tâches déjà terminées
        foreach (range(1, 3) as $i) {
            $doneAt = $now->copy()->subDays(rand(1, 10))->setHour(15)->setMinute(0);

            Task::create([
                'user_id'     => $user->id,
                'client_id'   => $clients->random()->id,
                'title'       => 'Tâche terminée #' . $i,
                'description' => 'Action réalisée et clôturée.',
                'due_at'      => $doneAt->copy()->subHours(2),
                'status'      => 'done',
                'completed_at'=> $doneAt,
            ]);
        }
    }
}
