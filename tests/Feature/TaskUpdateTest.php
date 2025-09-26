<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use App\UserRole;
use App\TaskStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TaskUpdateTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * Test manager can update any task.
     */
    public function test_manager_can_update_any_task(): void
    {
        $manager = User::factory()->create(['role' => UserRole::MANAGER]);
        $project = Project::factory()->create(['created_by' => $manager->id]);
        $task = Task::factory()->create(['project_id' => $project->id]);
        
        Sanctum::actingAs($manager);

        $updateData = [
            'title' => 'Updated Task Title',
            'description' => 'Updated description',
            'status' => TaskStatus::IN_PROGRESS->value,
            'due_date' => now()->addDays(7)->format('Y-m-d'),
        ];

        $response = $this->putJson("/api/tasks/{$task->id}", $updateData);

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'message',
                     'data' => [
                         'id',
                         'title',
                         'description',
                         'status',
                         'due_date'
                     ]
                 ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => $updateData['title'],
            'description' => $updateData['description'],
            'status' => TaskStatus::IN_PROGRESS->value,
        ]);
    }

    /**
     * Test assigned user can update their own task.
     */
    public function test_assigned_user_can_update_their_own_task(): void
    {
        $user = User::factory()->create(['role' => UserRole::USER]);
        $manager = User::factory()->create(['role' => UserRole::MANAGER]);
        $project = Project::factory()->create(['created_by' => $manager->id]);
        $task = Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $user->id,
        ]);
        
        Sanctum::actingAs($user);

        $updateData = [
            'title' => 'Updated by assigned user',
            'status' => TaskStatus::DONE->value,
        ];

        $response = $this->putJson("/api/tasks/{$task->id}", $updateData);

        $response->assertStatus(200);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => $updateData['title'],
            'status' => TaskStatus::DONE->value,
        ]);
    }

    /**
     * Test user cannot update task not assigned to them.
     */
    public function test_user_cannot_update_task_not_assigned_to_them(): void
    {
        $user = User::factory()->create(['role' => UserRole::USER]);
        $otherUser = User::factory()->create(['role' => UserRole::USER]);
        $manager = User::factory()->create(['role' => UserRole::MANAGER]);
        $project = Project::factory()->create(['created_by' => $manager->id]);
        $task = Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $otherUser->id,
        ]);
        
        Sanctum::actingAs($user);

        $updateData = [
            'title' => 'Unauthorized update attempt',
        ];

        $response = $this->putJson("/api/tasks/{$task->id}", $updateData);

        $response->assertStatus(403);
    }

    /**
     * Test unauthenticated user cannot update task.
     */
    public function test_unauthenticated_user_cannot_update_task(): void
    {
        $task = Task::factory()->create();

        $updateData = [
            'title' => 'Unauthorized update',
        ];

        $response = $this->putJson("/api/tasks/{$task->id}", $updateData);

        $response->assertStatus(401);
    }

    /**
     * Test task update with invalid data.
     */
    public function test_task_update_fails_with_invalid_data(): void
    {
        $manager = User::factory()->create(['role' => UserRole::MANAGER]);
        $project = Project::factory()->create(['created_by' => $manager->id]);
        $task = Task::factory()->create(['project_id' => $project->id]);
        
        Sanctum::actingAs($manager);

        $updateData = [
            'title' => '', // Empty title
            'status' => 'invalid_status',
            'due_date' => 'invalid_date',
        ];

        $response = $this->putJson("/api/tasks/{$task->id}", $updateData);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['title', 'status', 'due_date']);
    }

    /**
     * Test manager can create task.
     */
    public function test_manager_can_create_task(): void
    {
        $manager = User::factory()->create(['role' => UserRole::MANAGER]);
        $project = Project::factory()->create(['created_by' => $manager->id]);
        
        Sanctum::actingAs($manager);

        $taskData = [
            'title' => 'New Task',
            'description' => 'Task description',
            'status' => TaskStatus::PENDING->value,
            'due_date' => now()->addDays(7)->format('Y-m-d'),
        ];

        $response = $this->postJson("/api/projects/{$project->id}/tasks", $taskData);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'success',
                     'message',
                     'data' => [
                         'id',
                         'title',
                         'description',
                         'status',
                         'project_id'
                     ]
                 ]);

        $this->assertDatabaseHas('tasks', [
            'title' => $taskData['title'],
            'project_id' => $project->id,
            'created_by' => $manager->id,
        ]);
    }

    /**
     * Test user cannot create task.
     */
    public function test_user_cannot_create_task(): void
    {
        $user = User::factory()->create(['role' => UserRole::USER]);
        $project = Project::factory()->create();
        
        Sanctum::actingAs($user);

        $taskData = [
            'title' => 'Unauthorized task creation',
            'description' => 'Should not be created',
        ];

        $response = $this->postJson("/api/projects/{$project->id}/tasks", $taskData);

        $response->assertStatus(403);
    }
}
