<?php

namespace App\Repositories;

use App\TaskStatus;
use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Carbon\Carbon;

class TaskRepository extends BaseRepository implements TaskRepositoryInterface
{
    public function __construct(Task $task)
    {
        parent::__construct($task);
    }

    /**
     * Get tasks by project.
     */
    public function getByProject(int $projectId, int $perPage = 15)
    {
        return $this->model->where('project_id', $projectId)
                          ->with(['assignee', 'project', 'comments'])
                          ->orderBy('created_at', 'desc')
                          ->paginate($perPage);
    }

    /**
     * Get tasks assigned to specific user.
     */
    public function getByAssignee(int $userId, int $perPage = 15)
    {
        return $this->model->where('assigned_to', $userId)
                          ->with(['project', 'comments'])
                          ->orderBy('due_date', 'asc')
                          ->paginate($perPage);
    }

    /**
     * Get tasks by status.
     */
    public function getByStatus(string $status, int $perPage = 15)
    {
        return $this->model->filterByStatus($status)
                          ->with(['assignee', 'project'])
                          ->orderBy('due_date', 'asc')
                          ->paginate($perPage);
    }

    /**
     * Get overdue tasks.
     */
    public function getOverdue(int $perPage = 15)
    {
        return $this->model->where('due_date', '<', Carbon::now())
                          ->where('status', '!=', TaskStatus::DONE->value)
                          ->with(['assignee', 'project'])
                          ->orderBy('due_date', 'asc')
                          ->paginate($perPage);
    }

    /**
     * Get tasks due today.
     */
    public function getDueToday(int $perPage = 15)
    {
        return $this->model->whereDate('due_date', Carbon::today())
                          ->where('status', '!=', TaskStatus::DONE->value)
                          ->with(['assignee', 'project'])
                          ->orderBy('due_date', 'asc')
                          ->paginate($perPage);
    }

    /**
     * Search tasks with filters.
     */
    public function searchTasks(array $filters, int $perPage = 15)
    {
        $query = $this->model->with(['assignee', 'project']);

        $query = $this->applyFilters($query, $filters);

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Get task with details (project, assignee, comments).
     */
    public function getTaskWithDetails(int $taskId): ?Task
    {
        return $this->model->with(['project', 'assignee', 'comments.user'])
                          ->find($taskId);
    }

    /**
     * Get user's assigned tasks.
     */
    public function getUserAssignedTasks(int $userId, array $filters = [], int $perPage = 15)
    {
        $query = $this->model->where('assigned_to', $userId)
                            ->with(['project']);

        $query = $this->applyFilters($query, $filters);

        return $query->orderBy('due_date', 'asc')->paginate($perPage);
    }

    /**
     * Apply filters to the task query.
     */
    protected function applyFilters($query, array $filters)
    {
        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->searchByTitle($search)
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (isset($filters['status'])) {
            $query->filterByStatus($filters['status']);
        }

        if (isset($filters['project_id'])) {
            $query->where('project_id', $filters['project_id']);
        }

        if (isset($filters['assigned_to'])) {
            $query->where('assigned_to', $filters['assigned_to']);
        }

        if (isset($filters['due_date_from'])) {
            $query->whereDate('due_date', '>=', $filters['due_date_from']);
        }

        if (isset($filters['due_date_to'])) {
            $query->whereDate('due_date', '<=', $filters['due_date_to']);
        }

        if (isset($filters['overdue']) && $filters['overdue']) {
            $query->where('due_date', '<', Carbon::now())
                  ->where('status', '!=', TaskStatus::DONE->value);
        }

        return $query;
    }

    /**
     * Check if user has tasks in a specific project.
     */
    public function userHasTasksInProject(int $userId, int $projectId): bool
    {
        return $this->model->where('assigned_to', $userId)
                          ->where('project_id', $projectId)
                          ->exists();
    }

    /**
     * Get user's tasks as array (for service layer).
     */
    public function getUserTasksArray(int $userId): array
    {
        return $this->model->where('assigned_to', $userId)
                          ->with(['project', 'assignee'])
                          ->orderBy('created_at', 'desc')
                          ->get()
                          ->toArray();
    }

    /**
     * Update task assignment.
     */
    public function updateAssignment(int $taskId, ?int $assignedTo): bool
    {
        return $this->model->where('id', $taskId)
                          ->update(['assigned_to' => $assignedTo]);
    }
}