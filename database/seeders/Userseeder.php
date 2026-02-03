<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Ton compte principal
        User::updateOrCreate(
            ['email' => 'arthur.asselin07@gmail.com'],
            [
                'name' => 'Arthur Asselin',
                'password' => Hash::make('12345678'),
            ]
        );

        // Quelques autres utilisateurs de démo
        User::factory()->count(4)->create();
    }
}
