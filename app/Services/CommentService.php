<?php

namespace App\Services;

use App\Models\Comment;
use App\Repositories\CommentRepository;
use App\Repositories\TaskRepository;
use App\Data\CommentData;
use App\Data\CommentFilterData;

class CommentService
{
    protected CommentRepository $commentRepository;
    protected TaskRepository $taskRepository;

    public function __construct(CommentRepository $commentRepository, TaskRepository $taskRepository)
    {
        $this->commentRepository = $commentRepository;
        $this->taskRepository = $taskRepository;
    }

    /**
     * Create a new comment.
     */
    public function createComment(CommentData $commentData): Comment
    {
        $data = $commentData->toArray();
        // Map 'content' field to 'body' for database storage
        if (isset($data['content'])) {
            $data['body'] = $data['content'];
            unset($data['content']);
        }
        
        $comment = $this->commentRepository->create($data);
        return $comment->load(['user', 'task']);
    }
}