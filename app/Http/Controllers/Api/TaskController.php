<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Task\TaskRequest;
use App\Http\Resources\TaskResource;
use App\Http\Response\ApiResponse;
use App\Services\TaskService;
use App\Models\Task;
use App\Models\Project;
use App\Data\TaskData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    protected TaskService $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    /**
     * Get tasks for a specific project.
     * 
     * @route GET /api/projects/{project_id}/tasks
     * @middleware auth:sanctum
     */
    public function getProjectTasks(Project $project, Request $request): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 15);
            $tasks = $this->taskService->getTasksByProject($project->id, $perPage);

            return ApiResponse::paginated(
                TaskResource::collection($tasks),
                'Project tasks retrieved successfully'
            );
        } catch (\Exception $e) {
            return ApiResponse::serverError('Failed to retrieve project tasks');
        }
    }

    /**
     * Get a specific task.
     * 
     * @route GET /api/tasks/{id}
     * @middleware auth:sanctum
     */
    public function show(Task $task): JsonResponse
    {
        try {
            return ApiResponse::resource(
                new TaskResource($task->load(['project', 'assignee', 'creator'])),
                'Task retrieved successfully'
            );
        } catch (\Exception $e) {
            return ApiResponse::serverError('Failed to retrieve task');
        }
    }

    /**
     * Create a new task for a project.
     * 
     * @route POST /api/projects/{project_id}/tasks
     * @middleware auth:sanctum, role:manager
     */
    public function store(Project $project, TaskRequest $request): JsonResponse
    {
        try {
            $validatedData = $request->validated();
            $validatedData['project_id'] = $project->id;
            $validatedData['created_by'] = $request->user()->id;
            
            $taskData = TaskData::from($validatedData);

            $task = $this->taskService->createTask($taskData);

            return ApiResponse::resource(
                new TaskResource($task->load(['project', 'assignee', 'creator'])),
                'Task created successfully',
                201
            );
        } catch (\Exception $e) {
            return ApiResponse::serverError('Failed to create task');
        }
    }

    /**
     * Update a task.
     * 
     * @route PUT /api/tasks/{id}
     * @middleware auth:sanctum (manager/assigned user only)
     */
    public function update(TaskRequest $request, Task $task): JsonResponse
    {
        try {
            $user = $request->user();
            
            // Check if user can manage this task (manager or assigned user)
            if (!$this->taskService->canManageTask($task, $user->id)) {
                return ApiResponse::forbidden('You are not authorized to update this task');
            }

            $validatedData = $request->validated();
            $updated = $this->taskService->updateTaskFromArray($task->id, $validatedData);

            if (!$updated) {
                return ApiResponse::error('Failed to update task');
            }

            $updatedTask = $this->taskService->getTaskById($task->id);
            
            return ApiResponse::resource(
                new TaskResource($updatedTask),
                'Task updated successfully'
            );
        } catch (\Exception $e) {
            return ApiResponse::serverError('Failed to update task');
        }
    }

    /**
     * Delete a task.
     * 
     * @route DELETE /api/tasks/{id}
     * @middleware auth:sanctum, role:manager
     */
    public function destroy(Task $task, Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            
            // Double-check authorization (middleware already handles this, but for explicit validation)
            if (!$this->taskService->canDeleteTask($task, $user->id)) {
                return ApiResponse::forbidden('You are not authorized to delete this task');
            }

            $deleted = $this->taskService->deleteTask($task->id);

            if (!$deleted) {
                return ApiResponse::error('Failed to delete task');
            }

            return ApiResponse::success(null, 'Task deleted successfully');
        } catch (\Exception $e) {
            return ApiResponse::serverError('Failed to delete task');
        }
    }
}