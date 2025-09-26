<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use App\Models\Comment;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CommentAdditionTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * Test authenticated user can add comment to task.
     */
    public function test_authenticated_user_can_add_comment_to_task(): void
    {
        $user = User::factory()->create(['role' => UserRole::USER]);
        $project = Project::factory()->create();
        $task = Task::factory()->create(['project_id' => $project->id]);
        
        Sanctum::actingAs($user);

        $commentData = [
            'content' => 'This is a test comment on the task.',
        ];

        $response = $this->postJson("/api/tasks/{$task->id}/comments", $commentData);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'success',
                     'message',
                     'data' => [
                         'id',
                         'content',
                         'user_id',
                         'task_id',
                         'created_at'
                     ]
                 ]);

        $this->assertDatabaseHas('comments', [
            'body' => $commentData['content'],
            'user_id' => $user->id,
            'task_id' => $task->id,
        ]);
    }

    /**
     * Test manager can add comment to task.
     */
    public function test_manager_can_add_comment_to_task(): void
    {
        $manager = User::factory()->create(['role' => UserRole::MANAGER]);
        $project = Project::factory()->create(['created_by' => $manager->id]);
        $task = Task::factory()->create(['project_id' => $project->id]);
        
        Sanctum::actingAs($manager);

        $commentData = [
            'content' => 'Manager comment on the task progress.',
        ];

        $response = $this->postJson("/api/tasks/{$task->id}/comments", $commentData);

        $response->assertStatus(201);

        $this->assertDatabaseHas('comments', [
            'body' => $commentData['content'],
            'user_id' => $manager->id,
            'task_id' => $task->id,
        ]);
    }

    /**
     * Test unauthenticated user cannot add comment.
     */
    public function test_unauthenticated_user_cannot_add_comment(): void
    {
        $task = Task::factory()->create();

        $commentData = [
            'content' => 'Unauthorized comment attempt.',
        ];

        $response = $this->postJson("/api/tasks/{$task->id}/comments", $commentData);

        $response->assertStatus(401);
    }

    /**
     * Test comment addition with empty content fails.
     */
    public function test_comment_addition_fails_with_empty_content(): void
    {
        $user = User::factory()->create(['role' => UserRole::USER]);
        $task = Task::factory()->create();
        
        Sanctum::actingAs($user);

        $commentData = [
            'content' => '', // Empty content
        ];

        $response = $this->postJson("/api/tasks/{$task->id}/comments", $commentData);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['content']);
    }

    /**
     * Test comment addition with missing content fails.
     */
    public function test_comment_addition_fails_with_missing_content(): void
    {
        $user = User::factory()->create(['role' => UserRole::USER]);
        $task = Task::factory()->create();
        
        Sanctum::actingAs($user);

        $response = $this->postJson("/api/tasks/{$task->id}/comments", []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['content']);
    }

    /**
     * Test comment addition to non-existent task fails.
     */
    public function test_comment_addition_to_non_existent_task_fails(): void
    {
        $user = User::factory()->create(['role' => UserRole::USER]);
        Sanctum::actingAs($user);

        $commentData = [
            'content' => 'Comment on non-existent task.',
        ];

        $response = $this->postJson("/api/tasks/999999/comments", $commentData);

        $response->assertStatus(404);
    }

    /**
     * Test long comment content is accepted.
     */
    public function test_long_comment_content_is_accepted(): void
    {
        $user = User::factory()->create(['role' => UserRole::USER]);
        $task = Task::factory()->create();
        
        Sanctum::actingAs($user);

        $longContent = trim(str_repeat('This is a very long comment content. ', 25)); // Keeps it under 1000 chars
        
        $commentData = [
            'content' => $longContent,
        ];

        $response = $this->postJson("/api/tasks/{$task->id}/comments", $commentData);

        $response->assertStatus(201);

        $this->assertDatabaseHas('comments', [
            'body' => $commentData['content'],
            'user_id' => $user->id,
            'task_id' => $task->id,
        ]);
    }

    /**
     * Test comment includes user and task relationships.
     */
    public function test_comment_includes_user_and_task_relationships(): void
    {
        $user = User::factory()->create(['role' => UserRole::USER]);
        $task = Task::factory()->create();
        
        Sanctum::actingAs($user);

        $commentData = [
            'content' => 'Comment with relationships test.',
        ];

        $response = $this->postJson("/api/tasks/{$task->id}/comments", $commentData);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'success',
                     'message',
                     'data' => [
                         'id',
                         'content',
                         'user' => [
                             'id',
                             'name',
                             'email'
                         ],
                         'task' => [
                             'id',
                             'title'
                         ]
                     ]
                 ]);
    }
}
