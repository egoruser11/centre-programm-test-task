<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(3),
            'status' => $this->faker->randomElement(['planned', 'in_progress', 'done']),
            'ended_at' => $this->faker->optional(0.3)->dateTimeBetween('now', '+1 month'),
            'assigner_id' => User::factory(),
        ];
    }
}
