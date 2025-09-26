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
        // Seed users using dedicated seeders
        $this->call([
            AdminSeeder::class,
            ManagerSeeder::class,
            UserSeeder::class,
        ]);

        // Get all users for random assignment
        $allUsers = User::all();
        
        // Get admins and managers for project creation
        $projectCreators = User::whereIn('role', ['admin', 'manager'])->get();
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

        // Users are already created by the dedicated seeders above
    }
}
