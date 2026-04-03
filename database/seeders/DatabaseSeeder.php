<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $tasks = [
            [
                'title'       => 'Set up project repository',
                'description' => 'Initialize Git repo, add .gitignore and README.',
                'status'      => 'done',
            ],
            [
                'title'       => 'Design database schema',
                'description' => 'Define tables and relationships for the application.',
                'status'      => 'done',
            ],
            [
                'title'       => 'Implement REST API',
                'description' => 'Build CRUD endpoints for task management.',
                'status'      => 'in_progress',
            ],
            [
                'title'       => 'Write feature tests',
                'description' => 'Cover all API endpoints with PHPUnit tests.',
                'status'      => 'pending',
            ],
            [
                'title'       => 'Deploy to production',
                'description' => 'Configure server and run migrations in prod environment.',
                'status'      => 'pending',
            ],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}
