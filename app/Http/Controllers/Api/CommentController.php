<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Comment\CommentRequest;
use App\Http\Resources\CommentResource;
use App\Http\Response\ApiResponse;
use App\Services\CommentService;
use App\Models\Task;
use App\Data\CommentData;
use Illuminate\Http\JsonResponse;

class CommentController extends Controller
{
    protected CommentService $commentService;

    public function __construct(CommentService $commentService)
    {
        $this->commentService = $commentService;
    }

    /**
     * Create a new comment for a task.
     * 
     * @route POST /api/tasks/{task_id}/comments
     * @middleware auth:sanctum
     */
    public function store(Task $task, CommentRequest $request): JsonResponse
    {
        try {
            $validatedData = $request->validated();
            $validatedData['task_id'] = $task->id;
            $validatedData['user_id'] = $request->user()->id;
            
            $commentData = CommentData::from($validatedData);

            $comment = $this->commentService->createComment($commentData);

            return ApiResponse::resource(
                new CommentResource($comment),
                'Comment created successfully',
                201
            );
        } catch (\Exception $e) {
            return ApiResponse::serverError('Failed to create comment');
        }
    }
}