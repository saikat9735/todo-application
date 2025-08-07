<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Todo;

class TodoSeeder extends Seeder
{
    public function run(): void
    {
        Todo::create([
            'title' => 'Learn Laravel',
            'description' => 'Study Laravel framework fundamentals and best practices',
            'completed' => false,
            'due_date' => now()->addDays(7)
        ]);

        Todo::create([
            'title' => 'Build React App',
            'description' => 'Create a modern React application with hooks and context',
            'completed' => false,
            'due_date' => now()->addDays(5)
        ]);

        Todo::create([
            'title' => 'Deploy Application',
            'description' => 'Deploy the full-stack todo application to production',
            'completed' => false,
            'due_date' => now()->addDays(14)
        ]);
    }
} 