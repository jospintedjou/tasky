<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'role_label' => $this->role_label,
            'email_verified_at' => $this->email_verified_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            
            // Conditional relationships (simplified to avoid circular references)
            'projects' => $this->when($this->relationLoaded('projects'), function () {
                return $this->projects->map(function ($project) {
                    return [
                        'id' => $project->id,
                        'title' => $project->title,
                        'completion_percentage' => $project->completion_percentage,
                        'created_at' => $project->created_at->format('Y-m-d H:i:s'),
                    ];
                });
            }),
            'assigned_tasks' => $this->when($this->relationLoaded('assignedTasks'), function () {
                return $this->assignedTasks->map(function ($task) {
                    return [
                        'id' => $task->id,
                        'title' => $task->title,
                        'status' => $task->status,
                        'due_date' => $task->due_date?->format('Y-m-d'),
                        'is_overdue' => $task->is_overdue,
                    ];
                });
            }),
            'comments' => CommentResource::collection($this->whenLoaded('comments')),
            
            // Statistics when loaded
            'projects_count' => $this->when(isset($this->projects_count), $this->projects_count),
            'assigned_tasks_count' => $this->when(isset($this->assigned_tasks_count), $this->assigned_tasks_count),
            'comments_count' => $this->when(isset($this->comments_count), $this->comments_count),
        ];
    }

    /**
     * Get additional data that should be returned with the resource array.
     *
     * @return array<string, mixed>
     */
    public function with(Request $request): array
    {
        return [
            'meta' => [
                'version' => '1.0.0',
                'timestamp' => now()->toISOString(),
            ],
        ];
    }
}