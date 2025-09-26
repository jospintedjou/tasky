<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class CommentFilterData extends Data
{
    public function __construct(
        public ?int $task_id = null,
        public ?int $user_id = null,
        public ?int $project_id = null,
        public ?string $content = null,
        public ?string $search = null,
    ) {}
}