<?php

namespace App\Repositories\Contracts;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Collection;

interface CommentRepositoryInterface extends RepositoryInterface
{
    /**
     * Get comments by task.
     */
    public function getByTask(int $taskId, int $perPage = 15);

    /**
     * Get comments by user.
     */
    public function getByUser(int $userId, int $perPage = 15);

    /**
     * Search comments with filters.
     */
    public function searchComments(array $filters, int $perPage = 15);

    /**
     * Get comment with user relationship.
     */
    public function getCommentWithUser(int $commentId): ?Comment;

    /**
     * Get recent comments for a project.
     */
    public function getRecentCommentsByProject(int $projectId, int $limit = 10);
}