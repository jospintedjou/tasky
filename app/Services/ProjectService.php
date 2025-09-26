<?php

namespace App\Services;

use App\Models\Project;
use App\Repositories\ProjectRepository;
use App\Data\ProjectData;
use App\Data\ProjectFilterData;
use Illuminate\Support\Facades\Cache;

class ProjectService
{
    protected ProjectRepository $projectRepository;

    public function __construct(ProjectRepository $projectRepository)
    {
        $this->projectRepository = $projectRepository;
    }

    /**
     * Get all projects with optional filters and caching.
     */
    public function getAllProjects(ProjectFilterData $filters, bool $paginate = true, int $perPage = 15)
    {
        // Generate cache key based on filters, pagination, and version
        $version = $this->getCacheVersion();
        $cacheKey = "projects_v{$version}_" . md5(serialize($filters->toArray()) . $paginate . $perPage);
        
        // Cache for 10 minutes
        return Cache::remember($cacheKey, 600, function () use ($filters, $paginate, $perPage) {
            return $this->projectRepository->all($filters->toArray(), $paginate, $perPage);
        });
    }

    /**
     * Get project by ID with caching.
     */
    public function getProjectById(int $id): ?Project
    {
        $version = $this->getCacheVersion();
        $cacheKey = "project_v{$version}_{$id}";
        
        // Cache individual projects for 30 minutes
        return Cache::remember($cacheKey, 1800, function () use ($id) {
            return $this->projectRepository->findById($id);
        });
    }

    /**
     * Create a new project.
     */
    public function createProject(ProjectData $projectData, int $createdBy): Project
    {
        $data = $projectData->toArray();
        $data['created_by'] = $createdBy;
        
        $project = $this->projectRepository->create($data);
        
        // Clear project listings cache
        $this->clearProjectsCache();
        
        return $project;
    }

    /**
     * Update project.
     */
    public function updateProject(int $id, ProjectData $projectData): bool
    {
        $updated = $this->projectRepository->update($id, $projectData->toArray());
        
        if ($updated) {
            // Clear cache by incrementing version
            $this->clearProjectsCache();
        }
        
        return $updated;
    }

    /**
     * Delete project.
     */
    public function deleteProject(int $id): bool
    {
        $deleted = $this->projectRepository->delete($id);
        
        if ($deleted) {
            // Clear cache by incrementing version
            $this->clearProjectsCache();
        }
        
        return $deleted;
    }

    /**
     * Check if user can manage project.
     */
    public function canManageProject(Project $project, int $userId): bool
    {
        return $project->created_by === $userId;
    }

    /**
     * Clear all project listings cache.
     */
    private function clearProjectsCache(): void
    {
        // Use a simple approach: clear cache with a version key
        Cache::forget('projects_cache_version');
        
        // Force increment of cache version to invalidate all project caches
        Cache::increment('projects_cache_version', 1);
    }

    /**
     * Get current cache version for projects.
     */
    private function getCacheVersion(): int
    {
        return Cache::get('projects_cache_version', 1);
    }
}