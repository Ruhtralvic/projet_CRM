<?php

namespace Database\Factories;

use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        $isDone = $this->faker->boolean(40); // 40% de tâches terminées

        $dueAtFuture = $this->faker->dateTimeBetween('now', '+14 days');
        $dueAtPast   = $this->faker->dateTimeBetween('-14 days', 'now');

        $dueAt = $isDone ? $dueAtPast : $dueAtFuture;

        return [
            // user_id & client_id seront forcés dans le seeder
            'title'        => ucfirst($this->faker->words(4, true)),
            'description'  => $this->faker->sentence(12),
            'due_at'       => $dueAt,
            'status'       => $isDone ? 'done' : 'pending',
            'completed_at' => $isDone ? $this->faker->dateTimeBetween($dueAt, 'now') : null,
        ];
    }
}
