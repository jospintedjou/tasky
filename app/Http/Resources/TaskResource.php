<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'status_label' => $this->status_label,
            'project_id' => $this->project_id,
            'assigned_to' => $this->assigned_to,
            'due_date' => $this->due_date?->format('Y-m-d'),
            'is_overdue' => $this->is_overdue,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            
            // Conditional relationships (simplified to avoid circular references)
            'project' => $this->when($this->relationLoaded('project'), function () {
                return [
                    'id' => $this->project->id,
                    'title' => $this->project->title,
                    'created_by' => $this->project->created_by,
                ];
            }),
            'assignee' => $this->when($this->relationLoaded('assignee') && $this->assignee, function () {
                return [
                    'id' => $this->assignee->id,
                    'name' => $this->assignee->name,
                    'email' => $this->assignee->email,
                    'role' => $this->assignee->role,
                ];
            }),
            'comments' => CommentResource::collection($this->whenLoaded('comments')),
            
            // Statistics when loaded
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