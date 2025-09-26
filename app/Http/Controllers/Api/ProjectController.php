<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Project\ProjectRequest;
use App\Http\Response\ApiResponse;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use App\Services\ProjectService;
use App\Data\ProjectData;
use App\Data\ProjectFilterData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    protected ProjectService $projectService;

    public function __construct(ProjectService $projectService)
    {
        $this->projectService = $projectService;
    }

    /**
     * Display a listing of projects.
     * 
     * @route GET /api/projects
     * @middleware auth:sanctum, role:admin,manager
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $filters = ProjectFilterData::from($request->only(['created_by', 'status', 'search', 'title', 'start_date', 'end_date']));
            $projects = $this->projectService->getAllProjects(
                $filters,
                true,
                $request->get('per_page', 15)
            );

            return ApiResponse::paginated(
                ProjectResource::collection($projects),
                'Projects retrieved successfully'
            );
        } catch (\Exception $e) {
            return ApiResponse::serverError('Failed to retrieve projects');
        }
    }

    /**
     * Store a newly created project.
     * 
     * @route POST /api/projects
     * @middleware auth:sanctum, role:admin,manager
     */
    public function store(ProjectRequest $request): JsonResponse
    {
        try {
            $projectData = ProjectData::from($request->validated());
            $project = $this->projectService->createProject(
                $projectData,
                $request->user()->id
            );

            return ApiResponse::resource(
                new ProjectResource($project),
                'Project created successfully',
                201
            );
        } catch (\Exception $e) {
            return ApiResponse::serverError('Failed to create project');
        }
    }

    /**
     * Display the specified project.
     * 
     * @route GET /api/projects/{project}
     * @middleware auth:sanctum
     */
    public function show(Project $project): JsonResponse
    {
        try {
            return ApiResponse::resource(
                new ProjectResource($project->load(['creator', 'tasks'])),
                'Project retrieved successfully'
            );
        } catch (\Exception $e) {
            return ApiResponse::serverError('Failed to retrieve project');
        }
    }

    /**
     * Update the specified project.
     * 
     * @route PUT /api/projects/{project}
     * @middleware auth:sanctum, role:admin,manager
     */
    public function update(ProjectRequest $request, Project $project): JsonResponse
    {
        try {
            // Check authorization
            if (!$this->projectService->canManageProject($project, $request->user()->id) && !$request->user()->isAdmin()) {
                return ApiResponse::forbidden('You can only update your own projects');
            }

            $projectData = ProjectData::from($request->validated());
            $this->projectService->updateProject($project->id, $projectData);

            return ApiResponse::resource(
                new ProjectResource($project->fresh()),
                'Project updated successfully'
            );
        } catch (\Exception $e) {
            return ApiResponse::serverError('Failed to update project');
        }
    }

    /**
     * Remove the specified project.
     * 
     * @route DELETE /api/projects/{project}
     * @middleware auth:sanctum, role:admin,manager
     */
    public function destroy(Project $project, Request $request): JsonResponse
    {
        try {
            // Check authorization
            if (!$this->projectService->canManageProject($project, $request->user()->id) && !$request->user()->isAdmin()) {
                return ApiResponse::forbidden('You can only delete your own projects');
            }

            $this->projectService->deleteProject($project->id);

            return ApiResponse::success(null, 'Project deleted successfully');
        } catch (\Exception $e) {
            return ApiResponse::serverError('Failed to delete project');
        }
    }


}