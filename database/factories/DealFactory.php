<?php

namespace Database\Factories;

use App\Models\Deal;
use Illuminate\Database\Eloquent\Factories\Factory;

class DealFactory extends Factory
{
    protected $model = Deal::class;

    public function definition(): array
    {
        $stages = ['lead', 'qualified', 'proposal', 'negotiation', 'closing'];
        $stage  = $this->faker->randomElement($stages);

        $status = $this->faker->boolean(70) ? 'open' : 'closed'; // 70% open
        $closedAt = $status === 'closed'
            ? $this->faker->dateTimeBetween('-2 months', 'now')
            : null;

        return [
            // user_id & client_id seront forcés dans le seeder
            'title'      => ucfirst($this->faker->words(3, true)),
            'amount'     => $this->faker->numberBetween(800, 20000),
            'stage'      => $stage,
            'status'     => $status,
            'closed_at'  => $closedAt,
            'notes'      => $this->faker->sentence(10),
        ];
    }
}
