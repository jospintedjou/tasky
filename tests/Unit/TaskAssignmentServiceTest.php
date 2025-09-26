<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Task;
use App\Services\TaskAssignmentService;
use App\Jobs\SendTaskAssignmentNotification;
use App\Repositories\TaskRepository;
use App\UserRole;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\TestCase;
use Mockery;

class TaskAssignmentServiceTest extends TestCase
{
    protected TaskAssignmentService $taskAssignmentService;

    protected function setUp(): void
    {
        parent::setUp();
        $mockRepository = Mockery::mock(TaskRepository::class);
        $this->taskAssignmentService = new TaskAssignmentService($mockRepository);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * Test TaskAssignmentService class instantiation.
     */
    public function test_task_assignment_service_instantiation(): void
    {
        $this->assertInstanceOf(TaskAssignmentService::class, $this->taskAssignmentService);
    }

    /**
     * Test check if user can assign tasks - manager can.
     */
    public function test_manager_can_assign_tasks(): void
    {
        $manager = new User(['role' => UserRole::MANAGER]);

        $result = $this->taskAssignmentService->canAssignTasks($manager);

        $this->assertTrue($result);
    }

    /**
     * Test check if user can assign tasks - regular user cannot.
     */
    public function test_regular_user_cannot_assign_tasks(): void
    {
        $user = new User(['role' => UserRole::USER]);

        $result = $this->taskAssignmentService->canAssignTasks($user);

        $this->assertFalse($result);
    }

    /**
     * Test check if admin can assign tasks - admin cannot.
     */
    public function test_admin_cannot_assign_tasks(): void
    {
        $admin = new User(['role' => UserRole::ADMIN]);

        $result = $this->taskAssignmentService->canAssignTasks($admin);

        $this->assertFalse($result);
    }

    /**
     * Test service methods exist and are callable.
     */
    public function test_service_has_required_methods(): void
    {
        $this->assertTrue(method_exists($this->taskAssignmentService, 'assignTask'));
        $this->assertTrue(method_exists($this->taskAssignmentService, 'unassignTask'));
        $this->assertTrue(method_exists($this->taskAssignmentService, 'reassignTask'));
        $this->assertTrue(method_exists($this->taskAssignmentService, 'getUserTasks'));
        $this->assertTrue(method_exists($this->taskAssignmentService, 'canAssignTasks'));
    }

    /**
     * Test getUserTasks method exists and returns array.
     */
    public function test_get_user_tasks_returns_array(): void
    {
        $user = new User();
        $user->id = 1;

        // Mock the repository to return an array
        $mockRepository = Mockery::mock(TaskRepository::class);
        $mockRepository->shouldReceive('getUserTasksArray')->with(1)->andReturn([]);
        
        $service = new TaskAssignmentService($mockRepository);
        $result = $service->getUserTasks($user);

        $this->assertIsArray($result);
    }
}
