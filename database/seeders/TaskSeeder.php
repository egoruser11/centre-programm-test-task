<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        if ($users->isEmpty()) {
            $users = User::factory(3)->create();
        }
        Task::factory(20)->create([
            'assigner_id' => fn() => $users->random()->id
        ]);
        Task::create([
            'title' => 'Разработать API для задач',
            'description' => 'Создать CRUD эндпоинты для управления задачами',
            'status' => 'in_progress',
            'ended_at' => now()->addDays(7),
            'assigner_id' => $users->first()->id,
        ]);
    }
}
