<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create 3 admins
        $admins = User::factory(3)->admin()->create();

        // Create 3 managers  
        $managers = User::factory(3)->manager()->create();

        // Create 5 regular users
        $users = User::factory(5)->user()->create();

        // Get all users for random assignment
        $allUsers = User::all();

        // Create 5 projects with random creators (admins or managers preferred)
        $projectCreators = $admins->concat($managers);
        $projects = collect();
        
        for ($i = 0; $i < 5; $i++) {
            $projects->push(
                Project::factory()->create([
                    'created_by' => $projectCreators->random()->id,
                ])
            );
        }

        // Create 10 tasks assigned to various users
        $tasks = collect();
        foreach ($projects as $project) {
            // Create 2 tasks per project (10 total)
            for ($j = 0; $j < 2; $j++) {
                $tasks->push(
                    Task::factory()->create([
                        'project_id' => $project->id,
                        'assigned_to' => $allUsers->random()->id,
                        'created_by' => $projectCreators->random()->id,
                    ])
                );
            }
        }

        // Create 10 comments on various tasks
        foreach ($tasks as $task) {
            Comment::factory()->create([
                'task_id' => $task->id,
                'user_id' => $allUsers->random()->id,
            ]);
        }

        // Create a default admin user for testing
        User::factory()->admin()->create([
            'name' => 'Admin User',
            'email' => 'admin@tasky.com',
            'password' => bcrypt('password'),
        ]);

        // Create a default manager user for testing
        User::factory()->manager()->create([
            'name' => 'Manager User',
            'email' => 'manager@tasky.com',
            'password' => bcrypt('password'),
        ]);

        // Create a default regular user for testing
        User::factory()->user()->create([
            'name' => 'Regular User',
            'email' => 'user@tasky.com',
            'password' => bcrypt('password'),
        ]);
    }
}
