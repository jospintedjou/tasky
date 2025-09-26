<?php

namespace App\Repositories\Contracts;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;

interface TaskRepositoryInterface extends RepositoryInterface
{
    /**
     * Get tasks by project.
     */
    public function getByProject(int $projectId, int $perPage = 15);

    /**
     * Get tasks assigned to specific user.
     */
    public function getByAssignee(int $userId, int $perPage = 15);

    /**
     * Get tasks by status.
     */
    public function getByStatus(string $status, int $perPage = 15);

    /**
     * Get overdue tasks.
     */
    public function getOverdue(int $perPage = 15);

    /**
     * Get tasks due today.
     */
    public function getDueToday(int $perPage = 15);

    /**
     * Search tasks with filters.
     */
    public function searchTasks(array $filters, int $perPage = 15);

    /**
     * Get task with details (project, assignee, comments).
     */
    public function getTaskWithDetails(int $taskId): ?Task;

    /**
     * Get user's assigned tasks.
     */
    public function getUserAssignedTasks(int $userId, array $filters = [], int $perPage = 15);
}