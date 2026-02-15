<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (range(1, 10) as $index) {
            Task::create([
                'title' => fake()->sentence(3),
                'is_done' => fake()->boolean(),
                'priority' => fake()->randomElement(['low', 'medium', 'high']),
                'due_date' => fake()->dateTimeBetween('now', '+1 month'),
            ]);
        }
    }
}
