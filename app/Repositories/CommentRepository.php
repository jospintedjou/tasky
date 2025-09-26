<?php

namespace App\Repositories;

use App\Models\Comment;
use App\Repositories\Contracts\CommentRepositoryInterface;

class CommentRepository extends BaseRepository implements CommentRepositoryInterface
{
    public function __construct(Comment $comment)
    {
        parent::__construct($comment);
    }

    /**
     * Get comments by task.
     */
    public function getByTask(int $taskId, int $perPage = 15)
    {
        return $this->model->where('task_id', $taskId)
                          ->with(['user'])
                          ->orderBy('created_at', 'desc')
                          ->paginate($perPage);
    }

    /**
     * Get comments by user.
     */
    public function getByUser(int $userId, int $perPage = 15)
    {
        return $this->model->where('user_id', $userId)
                          ->with(['task.project'])
                          ->orderBy('created_at', 'desc')
                          ->paginate($perPage);
    }

    /**
     * Search comments with filters.
     */
    public function searchComments(array $filters, int $perPage = 15)
    {
        $query = $this->model->with(['user', 'task']);

        $query = $this->applyFilters($query, $filters);

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Get comment with user relationship.
     */
    public function getCommentWithUser(int $commentId): ?Comment
    {
        return $this->model->with(['user', 'task.project'])
                          ->find($commentId);
    }

    /**
     * Get recent comments for a project.
     */
    public function getRecentCommentsByProject(int $projectId, int $limit = 10)
    {
        return $this->model->whereHas('task', function ($query) use ($projectId) {
                              $query->where('project_id', $projectId);
                          })
                          ->with(['user', 'task'])
                          ->orderBy('created_at', 'desc')
                          ->limit($limit)
                          ->get();
    }

    /**
     * Apply filters to the comment query.
     */
    protected function applyFilters($query, array $filters)
    {
        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->searchByContent($search);
        }

        if (isset($filters['task_id'])) {
            $query->where('task_id', $filters['task_id']);
        }

        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (isset($filters['project_id'])) {
            $query->whereHas('task', function ($q) use ($filters) {
                $q->where('project_id', $filters['project_id']);
            });
        }

        return $query;
    }
}