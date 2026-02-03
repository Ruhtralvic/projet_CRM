<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientFactory extends Factory
{
    protected $model = Client::class;

    public function definition(): array
    {
        return [
            // user_id sera fixé dans le seeder
            'name'             => $this->faker->name(),
            'company'          => $this->faker->company(),
            'email'            => $this->faker->unique()->companyEmail(),
            'phone'            => $this->faker->e164PhoneNumber(),
            'sector'           => $this->faker->randomElement([
                'SaaS', 'E-commerce', 'Conseil', 'Immobilier', 'Formation', 'Artisanat',
            ]),
            'origin'           => $this->faker->randomElement([
                'LinkedIn', 'Site web', 'Bouche-à-oreille', 'Publicité', 'Email', 'Évènement',
            ]),
            'estimated_budget' => $this->faker->numberBetween(500, 15000),
            'internal_notes'   => $this->faker->sentence(8),
        ];
    }
}
