<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Services\CommentService;
use App\Http\Requests\Api\Comment\CommentRequest;
use App\Http\Resources\CommentResource;
use App\Http\Response\ApiResponse;
use App\Data\CommentData;
use App\Data\CommentFilterData;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

/**
 * CommentController
 * 
 * Handles comment management operations.
 * 
 * Routes:
 * - GET /api/comments - index() - List comments with filters
 * - POST /api/comments - store() - Create new comment
 * - GET /api/comments/{comment} - show() - Get comment details
 * - PUT /api/comments/{comment} - update() - Update comment
 * - DELETE /api/comments/{comment} - destroy() - Delete comment
 * - GET /api/tasks/{task}/comments - taskComments() - Get task comments
 * - GET /api/my-comments - myComments() - Get authenticated user's comments
 * - GET /api/projects/{project}/comments/recent - recentProjectComments() - Get recent project comments
 * 
 * Middleware:
 * - auth:sanctum - All routes require authentication
 */
class CommentController extends Controller
{
    protected CommentService $commentService;

    public function __construct(CommentService $commentService)
    {
        $this->commentService = $commentService;
    }

    /**
     * Display a listing of comments.
     */
    public function index(Request $request): JsonResponse
    {
        $filters = CommentFilterData::from($request->only(['task_id', 'user_id', 'content', 'project_id', 'search']));
        $perPage = $request->get('per_page', 15);

        $comments = $this->commentService->getAllComments($filters, $perPage);

        return ApiResponse::success(CommentResource::collection($comments), 'Comments retrieved successfully');
    }

    /**
     * Store a newly created comment.
     */
    public function store(CommentRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        
        $commentData = CommentData::from($data);
        $comment = $this->commentService->createComment($commentData);

        return ApiResponse::created(new CommentResource($comment), 'Comment created successfully');
    }

    /**
     * Display the specified comment.
     */
    public function show(Comment $comment): JsonResponse
    {
        $commentWithDetails = $this->commentService->getCommentById($comment->id);
        
        if (!$commentWithDetails) {
            return ApiResponse::notFound('Comment not found');
        }

        return ApiResponse::success(new CommentResource($commentWithDetails), 'Comment retrieved successfully');
    }

    /**
     * Update the specified comment.
     */
    public function update(CommentRequest $request, Comment $comment): JsonResponse
    {
        // Check authorization - only comment author or project creator can update
        if (!$this->commentService->canManageComment($comment, Auth::id())) {
            return ApiResponse::forbidden('Unauthorized to update this comment');
        }

        $commentData = CommentData::from($request->validated());
        $updated = $this->commentService->updateComment($comment->id, $commentData);

        if (!$updated) {
            return ApiResponse::serverError('Failed to update comment');
        }

        $updatedComment = $this->commentService->getCommentById($comment->id);
        return ApiResponse::success(new CommentResource($updatedComment), 'Comment updated successfully');
    }

    /**
     * Remove the specified comment.
     */
    public function destroy(Comment $comment): JsonResponse
    {
        // Check authorization - only comment author or project creator can delete
        if (!$this->commentService->canManageComment($comment, Auth::id())) {
            return ApiResponse::forbidden('Unauthorized to delete this comment');
        }

        $deleted = $this->commentService->deleteComment($comment->id);

        if (!$deleted) {
            return ApiResponse::serverError('Failed to delete comment');
        }

        return ApiResponse::success(null, 'Comment deleted successfully');
    }

    /**
     * Get comments for a specific task.
     */
    public function taskComments(Request $request, int $taskId): JsonResponse
    {
        $perPage = $request->get('per_page', 15);

        $comments = $this->commentService->getCommentsByTask($taskId, $perPage);

        return ApiResponse::success(CommentResource::collection($comments), 'Task comments retrieved successfully');
    }

    /**
     * Get comments by authenticated user.
     */
    public function myComments(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);

        $comments = $this->commentService->getCommentsByUser(Auth::id(), $perPage);

        return ApiResponse::success(CommentResource::collection($comments), 'User comments retrieved successfully');
    }

    /**
     * Get recent comments for a project.
     */
    public function recentProjectComments(Request $request, int $projectId): JsonResponse
    {
        $limit = $request->get('limit', 10);

        $comments = $this->commentService->getRecentCommentsByProject($projectId, $limit);

        return ApiResponse::success(CommentResource::collection($comments), 'Recent project comments retrieved successfully');
    }

    /**
     * Search comments.
     */
    public function search(Request $request): JsonResponse
    {
        $filters = CommentFilterData::from($request->only(['task_id', 'user_id', 'content', 'project_id', 'search']));
        $perPage = $request->get('per_page', 15);

        $comments = $this->commentService->searchComments($filters, $perPage);

        return ApiResponse::success(CommentResource::collection($comments), 'Comments search completed successfully');
    }
}