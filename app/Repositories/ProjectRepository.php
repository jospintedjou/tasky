<?php

namespace App\Repositories;

use App\Models\Project;
use App\Repositories\Contracts\ProjectRepositoryInterface;

class ProjectRepository extends BaseRepository implements ProjectRepositoryInterface
{
    public function __construct(Project $project)
    {
        parent::__construct($project);
    }

    /**
     * Get projects created by specific user.
     */
    public function getByCreator(int $userId, bool $paginate = false, int $perPage = 15)
    {
        $query = $this->model->where('created_by', $userId)
                            ->with(['creator', 'tasks']);

        return $paginate ? $query->paginate($perPage) : $query->get();
    }

    /**
     * Get projects with tasks count.
     */
    public function getWithTasksCount(bool $paginate = false, int $perPage = 15)
    {
        $query = $this->model->withCount('tasks')
                            ->with(['creator']);

        return $paginate ? $query->paginate($perPage) : $query->get();
    }

    /**
     * Apply filters to the project query.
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

        if (isset($filters['created_by'])) {
            $query->where('created_by', $filters['created_by']);
        }

        if (isset($filters['start_date_from'])) {
            $query->where('start_date', '>=', $filters['start_date_from']);
        }

        if (isset($filters['start_date_to'])) {
            $query->where('start_date', '<=', $filters['start_date_to']);
        }

        if (isset($filters['end_date_from'])) {
            $query->where('end_date', '>=', $filters['end_date_from']);
        }

        if (isset($filters['end_date_to'])) {
            $query->where('end_date', '<=', $filters['end_date_to']);
        }

        return $query->with(['creator']);
    }
}