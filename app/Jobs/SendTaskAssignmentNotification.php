<?php

namespace App\Jobs;

use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssignedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendTaskAssignmentNotification implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    public Task $task;
    public User $assignedUser;
    public User $assignedBy;

    /**
     * Create a new job instance.
     */
    public function __construct(Task $task, User $assignedUser, User $assignedBy)
    {
        $this->task = $task;
        $this->assignedUser = $assignedUser;
        $this->assignedBy = $assignedBy;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Send notification to the assigned user
        $this->assignedUser->notify(new TaskAssignedNotification($this->task, $this->assignedBy));
    }
}
