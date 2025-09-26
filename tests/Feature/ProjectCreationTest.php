<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Project;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProjectCreationTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * Test admin can create project successfully.
     */
    public function test_admin_can_create_project_successfully(): void
    {
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);
        Sanctum::actingAs($admin);

        $projectData = [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph,
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addMonths(3)->format('Y-m-d'),
        ];

        $response = $this->postJson('/api/projects', $projectData);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'success',
                     'message',
                     'data' => [
                         'id',
                         'title',
                         'description',
                         'start_date',
                         'end_date',
                         'created_by'
                     ]
                 ]);

        $this->assertDatabaseHas('projects', [
            'title' => $projectData['title'],
            'description' => $projectData['description'],
            'created_by' => $admin->id,
        ]);
    }

    /**
     * Test manager cannot create project.
     */
    public function test_manager_cannot_create_project(): void
    {
        $manager = User::factory()->create(['role' => UserRole::MANAGER]);
        Sanctum::actingAs($manager);

        $projectData = [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph,
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addMonths(3)->format('Y-m-d'),
        ];

        $response = $this->postJson('/api/projects', $projectData);

        $response->assertStatus(403);
    }

    /**
     * Test user cannot create project.
     */
    public function test_user_cannot_create_project(): void
    {
        $user = User::factory()->create(['role' => UserRole::USER]);
        Sanctum::actingAs($user);

        $projectData = [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph,
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addMonths(3)->format('Y-m-d'),
        ];

        $response = $this->postJson('/api/projects', $projectData);

        $response->assertStatus(403);
    }

    /**
     * Test unauthenticated user cannot create project.
     */
    public function test_unauthenticated_user_cannot_create_project(): void
    {
        $projectData = [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph,
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addMonths(3)->format('Y-m-d'),
        ];

        $response = $this->postJson('/api/projects', $projectData);

        $response->assertStatus(401);
    }

    /**
     * Test project creation with invalid data.
     */
    public function test_project_creation_fails_with_invalid_data(): void
    {
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);
        Sanctum::actingAs($admin);

        $projectData = [
            // Missing required title
            'description' => $this->faker->paragraph,
            'start_date' => 'invalid-date',
            'end_date' => now()->subDays(1)->format('Y-m-d'), // End date before start date
        ];

        $response = $this->postJson('/api/projects', $projectData);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['title']);
    }

    /**
     * Test admin can view projects list.
     */
    public function test_authenticated_user_can_view_projects_list(): void
    {
        $user = User::factory()->create(['role' => UserRole::USER]);
        $projects = Project::factory()->count(3)->create();
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/projects');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'message',
                     'data' => [
                         'data' => [
                             '*' => [
                                 'id',
                                 'title',
                                 'description',
                                 'start_date',
                                 'end_date'
                             ]
                         ]
                     ]
                 ]);
    }

    /**
     * Test admin can view single project.
     */
    public function test_authenticated_user_can_view_single_project(): void
    {
        $user = User::factory()->create(['role' => UserRole::USER]);
        $project = Project::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson("/api/projects/{$project->id}");

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'message',
                     'data' => [
                         'id',
                         'title',
                         'description',
                         'start_date',
                         'end_date'
                     ]
                 ]);
    }
}
