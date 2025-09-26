<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Services\TaskService;
use App\Http\Requests\Api\Task\TaskRequest;
use App\Http\Resources\TaskResource;
use App\Http\Response\ApiResponse;
use App\Data\TaskData;
use App\Data\TaskFilterData;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

/**
 * TaskController
 * 
 * Handles task management operations.
 * 
 * Routes:
 * - GET /api/tasks - index() - List tasks with filters
 * - POST /api/tasks - store() - Create new task
 * - GET /api/tasks/{task} - show() - Get task details
 * - PUT /api/tasks/{task} - update() - Update task
 * - DELETE /api/tasks/{task} - destroy() - Delete task
 * - GET /api/my-tasks - myTasks() - Get authenticated user's assigned tasks
 * - GET /api/projects/{project}/tasks - projectTasks() - Get project tasks
 * - GET /api/tasks/overdue - overdue() - Get overdue tasks
 * - GET /api/tasks/due-today - dueToday() - Get tasks due today
 * - PUT /api/tasks/{task}/status - updateStatus() - Update task status
 * - PUT /api/tasks/{task}/assign - assignTask() - Assign task to user
 * 
 * Middleware:
 * - auth:sanctum - All routes require authentication
 */
class TaskController extends Controller
{
    protected TaskService $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    /**
     * Display a listing of tasks.
     */
    public function index(Request $request): JsonResponse
    {
        $filters = TaskFilterData::from($request->only(['status', 'project_id', 'assigned_to', 'due_date', 'search', 'title']));
        $perPage = $request->get('per_page', 15);

        $tasks = $this->taskService->getAllTasks($filters, $perPage);

        return ApiResponse::success(TaskResource::collection($tasks), 'Tasks retrieved successfully');
    }

    /**
     * Store a newly created task.
     */
    public function store(TaskRequest $request): JsonResponse
    {
        $taskData = TaskData::from($request->validated());
        $task = $this->taskService->createTask($taskData);

        return ApiResponse::created(new TaskResource($task), 'Task created successfully');
    }

    /**
     * Display the specified task.
     */
    public function show(Task $task): JsonResponse
    {
        $taskWithDetails = $this->taskService->getTaskById($task->id);
        
        if (!$taskWithDetails) {
            return ApiResponse::notFound('Task not found');
        }

        return ApiResponse::success(new TaskResource($taskWithDetails), 'Task retrieved successfully');
    }

    /**
     * Update the specified task.
     */
    public function update(TaskRequest $request, Task $task): JsonResponse
    {
        // Check authorization
        if (!$this->taskService->canManageTask($task, Auth::id())) {
            return ApiResponse::forbidden('Unauthorized to update this task');
        }

        $taskData = TaskData::from($request->validated());
        $updated = $this->taskService->updateTask($task->id, $taskData);

        if (!$updated) {
            return ApiResponse::serverError('Failed to update task');
        }

        $updatedTask = $this->taskService->getTaskById($task->id);
        return ApiResponse::success(new TaskResource($updatedTask), 'Task updated successfully');
    }

    /**
     * Remove the specified task.
     */
    public function destroy(Task $task): JsonResponse
    {
        // Check authorization - only project creator can delete tasks
        if ($task->project->created_by !== Auth::id()) {
            return ApiResponse::forbidden('Unauthorized to delete this task');
        }

        $deleted = $this->taskService->deleteTask($task->id);

        if (!$deleted) {
            return ApiResponse::serverError('Failed to delete task');
        }

        return ApiResponse::success(null, 'Task deleted successfully');
    }

    /**
     * Get tasks assigned to authenticated user.
     */
    public function myTasks(Request $request): JsonResponse
    {
        $filters = TaskFilterData::from($request->only(['status', 'project_id', 'due_date', 'search', 'title']));
        $perPage = $request->get('per_page', 15);

        $tasks = $this->taskService->getUserAssignedTasks(Auth::id(), $filters, $perPage);

        return ApiResponse::success(TaskResource::collection($tasks), 'Assigned tasks retrieved successfully');
    }

    /**
     * Get tasks for a specific project.
     */
    public function projectTasks(Request $request, int $projectId): JsonResponse
    {
        $perPage = $request->get('per_page', 15);

        $tasks = $this->taskService->getTasksByProject($projectId, $perPage);

        return ApiResponse::success(TaskResource::collection($tasks), 'Project tasks retrieved successfully');
    }

    /**
     * Get overdue tasks.
     */
    public function overdue(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);

        $tasks = $this->taskService->getOverdueTasks($perPage);

        return ApiResponse::success(TaskResource::collection($tasks), 'Overdue tasks retrieved successfully');
    }

    /**
     * Get tasks due today.
     */
    public function dueToday(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);

        $tasks = $this->taskService->getTasksDueToday($perPage);

        return ApiResponse::success(TaskResource::collection($tasks), 'Tasks due today retrieved successfully');
    }

    /**
     * Update task status.
     */
    public function updateStatus(Request $request, Task $task): JsonResponse
    {
        $request->validate([
            'status' => 'required|string|in:' . implode(',', \App\TaskStatus::values())
        ]);

        // Check authorization
        if (!$this->taskService->canManageTask($task, Auth::id())) {
            return ApiResponse::forbidden('Unauthorized to update this task');
        }

        $taskData = TaskData::from(['status' => $request->status, 'title' => $task->title, 'project_id' => $task->project_id]);
        $updated = $this->taskService->updateTask($task->id, $taskData);

        if (!$updated) {
            return ApiResponse::serverError('Failed to update task status');
        }

        $updatedTask = $this->taskService->getTaskById($task->id);
        return ApiResponse::success(new TaskResource($updatedTask), 'Task status updated successfully');
    }

    /**
     * Assign task to user.
     */
    public function assignTask(Request $request, Task $task): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id'
        ]);

        // Check authorization - only project creator can assign tasks
        if ($task->project->created_by !== Auth::id()) {
            return ApiResponse::forbidden('Unauthorized to assign this task');
        }

        $taskData = TaskData::from(['assigned_to' => $request->user_id, 'title' => $task->title, 'project_id' => $task->project_id]);
        $updated = $this->taskService->updateTask($task->id, $taskData);

        if (!$updated) {
            return ApiResponse::serverError('Failed to assign task');
        }

        $updatedTask = $this->taskService->getTaskById($task->id);
        return ApiResponse::success(new TaskResource($updatedTask), 'Task assigned successfully');
    }
}