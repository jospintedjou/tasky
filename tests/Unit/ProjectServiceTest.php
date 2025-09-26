<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Project;
use App\Services\ProjectService;
use App\Repositories\ProjectRepository;
use App\Data\ProjectData;
use App\Data\ProjectFilterData;
use App\UserRole;
use Illuminate\Support\Facades\Cache;
use PHPUnit\Framework\TestCase;
use Mockery;

class ProjectServiceTest extends TestCase
{
    protected ProjectService $projectService;
    protected $mockRepository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->mockRepository = Mockery::mock(ProjectRepository::class);
        $this->projectService = new ProjectService($this->mockRepository);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * Test ProjectService class instantiation.
     */
    public function test_project_service_instantiation(): void
    {
        $this->assertInstanceOf(ProjectService::class, $this->projectService);
    }

    /**
     * Test service has required methods.
     */
    public function test_service_has_required_methods(): void
    {
        $this->assertTrue(method_exists($this->projectService, 'getAllProjects'));
        $this->assertTrue(method_exists($this->projectService, 'getProjectById'));
        $this->assertTrue(method_exists($this->projectService, 'createProject'));
        $this->assertTrue(method_exists($this->projectService, 'updateProject'));
        $this->assertTrue(method_exists($this->projectService, 'deleteProject'));
        $this->assertTrue(method_exists($this->projectService, 'canManageProject'));
    }

    /**
     * Test getting cache version method.
     */
    public function test_get_cache_version(): void
    {
        Cache::shouldReceive('get')
            ->with('projects_cache_version', 1)
            ->andReturn(1);

        $reflection = new \ReflectionClass($this->projectService);
        $method = $reflection->getMethod('getCacheVersion');
        $method->setAccessible(true);

        $version = $method->invoke($this->projectService);

        $this->assertEquals(1, $version);
    }

    /**
     * Test clearing projects cache method.
     */
    public function test_clear_projects_cache(): void
    {
        Cache::shouldReceive('forget')
            ->with('projects_cache_version')
            ->once();

        Cache::shouldReceive('increment')
            ->with('projects_cache_version', 1)
            ->once();

        $reflection = new \ReflectionClass($this->projectService);
        $method = $reflection->getMethod('clearProjectsCache');
        $method->setAccessible(true);

        $method->invoke($this->projectService);

        // If we reach here without exception, the test passes
        $this->assertTrue(true);
    }

    /**
     * Test can manage project - owner can manage.
     */
    public function test_owner_can_manage_project(): void
    {
        $userId = 1;
        $project = new Project(['created_by' => $userId]);

        $result = $this->projectService->canManageProject($project, $userId);

        $this->assertTrue($result);
    }

    /**
     * Test can manage project - non-owner cannot manage.
     */
    public function test_non_owner_cannot_manage_project(): void
    {
        $userId = 1;
        $otherUserId = 2;
        $project = new Project(['created_by' => $otherUserId]);

        $result = $this->projectService->canManageProject($project, $userId);

        $this->assertFalse($result);
    }

    /**
     * Test delete project returns boolean.
     */
    public function test_delete_project_returns_boolean(): void
    {
        $projectId = 1;

        $this->mockRepository->shouldReceive('delete')
            ->with($projectId)
            ->andReturn(true);

        Cache::shouldReceive('forget')->once();
        Cache::shouldReceive('increment')->once();

        $result = $this->projectService->deleteProject($projectId);

        $this->assertTrue($result);
        $this->assertIsBool($result);
    }

    /**
     * Test update project returns boolean.
     */
    public function test_update_project_returns_boolean(): void
    {
        $projectId = 1;
        $projectData = Mockery::mock(ProjectData::class);
        $projectData->shouldReceive('toArray')->andReturn(['name' => 'Updated Project']);

        $this->mockRepository->shouldReceive('update')
            ->with($projectId, ['name' => 'Updated Project'])
            ->andReturn(true);

        Cache::shouldReceive('forget')->once();
        Cache::shouldReceive('increment')->once();

        $result = $this->projectService->updateProject($projectId, $projectData);

        $this->assertTrue($result);
        $this->assertIsBool($result);
    }
}
