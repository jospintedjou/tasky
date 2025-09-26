<?php

namespace App\Services;

use App\Models\Task;
use App\TaskStatus;
use App\Repositories\TaskRepository;
use App\Repositories\ProjectRepository;
use App\Data\TaskData;
use App\Data\TaskFilterData;

class TaskService
{
    protected TaskRepository $taskRepository;
    protected ProjectRepository $projectRepository;

    public function __construct(TaskRepository $taskRepository, ProjectRepository $projectRepository)
    {
        $this->taskRepository = $taskRepository;
        $this->projectRepository = $projectRepository;
    }



    /**
     * Get task by ID with details.
     */
    public function getTaskById(int $id): ?Task
    {
        return $this->taskRepository->getTaskWithDetails($id);
    }

    /**
     * Create a new task.
     */
    public function createTask(TaskData $taskData): Task
    {
        $data = $taskData->toArray();
        
        // Set default status if not provided
        if (!$taskData->status) {
            $data['status'] = TaskStatus::PENDING->value;
        }

        $task = $this->taskRepository->create($data);
        return $task->load(['project', 'assignee', 'creator']);
    }

    /**
     * Update task.
     */
    public function updateTask(int $id, TaskData $taskData): bool
    {
        $data = $taskData->toArray();
        
        // Remove fields that shouldn't be updated
        $updateData = array_filter([
            'title' => $data['title'] ?? null,
            'description' => $data['description'] ?? null,
            'assigned_to' => $data['assigned_to'] ?? null,
            'status' => $data['status'] ?? null,
            'due_date' => $data['due_date'] ?? null,
        ], function ($value) {
            return $value !== null;
        });
        
        return $this->taskRepository->update($id, $updateData);
    }

    /**
     * Update task from array data (for updates).
     */
    public function updateTaskFromArray(int $id, array $data): bool
    {
        // Only allow specific fields to be updated
        $updateData = array_filter([
            'title' => $data['title'] ?? null,
            'description' => $data['description'] ?? null,
            'assigned_to' => $data['assigned_to'] ?? null,
            'status' => $data['status'] ?? null,
            'due_date' => $data['due_date'] ?? null,
        ], function ($value) {
            return $value !== null;
        });
        
        return $this->taskRepository->update($id, $updateData);
    }

    /**
     * Delete task.
     */
    public function deleteTask(int $id): bool
    {
        return $this->taskRepository->delete($id);
    }

    /**
     * Get tasks by project.
     */
    public function getTasksByProject(int $projectId, int $perPage = 15)
    {
        return $this->taskRepository->getByProject($projectId, $perPage);
    }



    /**
     * Check if user can manage task (update/delete operations).
     */
    public function canManageTask(Task $task, int $userId): bool
    {
        $user = \App\Models\User::find($userId);
        
        if (!$user) {
            return false;
        }

        // Managers can manage any task
        if ($user->role === \App\UserRole::MANAGER) {
            return true;
        }

        // Assigned users can update their tasks (but not delete)
        return $task->assigned_to === $userId;
    }

    /**
     * Check if user can delete task (managers only).
     */
    public function canDeleteTask(Task $task, int $userId): bool
    {
        $user = \App\Models\User::find($userId);
        
        if (!$user) {
            return false;
        }

        // Only managers can delete tasks
        return $user->role === \App\UserRole::MANAGER;
    }
}