<?php

namespace App\Services;

use App\Jobs\SendTaskAssignmentNotification;
use App\Models\Task;
use App\Models\User;
use App\Repositories\TaskRepository;
use App\UserRole;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TaskAssignmentService
{
    protected TaskRepository $taskRepository;

    public function __construct(TaskRepository $taskRepository)
    {
        $this->taskRepository = $taskRepository;
    }
    /**
     * Assign a task to a user with validation
     */
    public function assignTask(Task $task, User $user, User $assignedBy): Task
    {
        $this->validateTaskAssignment($task, $user);

        $oldAssignedTo = $task->assigned_to;

        DB::transaction(function () use ($task, $user) {
            $this->taskRepository->updateAssignment($task->id, $user->id);
        });

        $updatedTask = $this->taskRepository->findById($task->id);

        // Send notification only if this is a new assignment (not an update)
        if (!$oldAssignedTo) {
            SendTaskAssignmentNotification::dispatch($updatedTask, $user, $assignedBy);
        }

        return $updatedTask;
    }

    /**
     * Unassign a task from a user
     */
    public function unassignTask(Task $task): Task
    {
        DB::transaction(function () use ($task) {
            $this->taskRepository->updateAssignment($task->id, null);
        });

        return $this->taskRepository->findById($task->id);
    }

    /**
     * Reassign a task to a different user
     */
    public function reassignTask(Task $task, User $newUser, User $assignedBy): Task
    {
        $this->validateTaskAssignment($task, $newUser);

        $oldAssignedTo = $task->assigned_to;

        DB::transaction(function () use ($task, $newUser) {
            $this->taskRepository->updateAssignment($task->id, $newUser->id);
        });

        $updatedTask = $this->taskRepository->findById($task->id);

        // Send notification to the newly assigned user (only if different from previous)
        if ($oldAssignedTo !== $newUser->id) {
            SendTaskAssignmentNotification::dispatch($updatedTask, $newUser, $assignedBy);
        }

        return $updatedTask;
    }

    /**
     * Validate if a task can be assigned to a user
     */
    private function validateTaskAssignment(Task $task, User $user): void
    {
        // Only users and managers can be assigned tasks
        if ($user->role === UserRole::ADMIN) {
            throw new InvalidArgumentException('Admins cannot be assigned tasks');
        }

        // Check if user has access to the project
        if (!$this->userHasProjectAccess($user, $task->project_id)) {
            throw new InvalidArgumentException('User does not have access to this project');
        }
    }

    /**
     * Check if user has access to the project
     */
    private function userHasProjectAccess(User $user, int $projectId): bool
    {
        // Managers have access to all projects
        if ($user->role === UserRole::MANAGER) {
            return true;
        }

        // Users only have access to projects with tasks assigned to them
        return $this->taskRepository->userHasTasksInProject($user->id, $projectId);
    }

    /**
     * Get all tasks assigned to a user
     */
    public function getUserTasks(User $user): array
    {
        return $this->taskRepository->getUserTasksArray($user->id);
    }

    /**
     * Check if user can assign/reassign tasks (managers only).
     */
    public function canAssignTasks(User $user): bool
    {
        return $user->role === UserRole::MANAGER;
    }


}