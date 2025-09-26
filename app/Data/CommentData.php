<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class CommentData extends Data
{
    public function __construct(
        public string $content,
        public int $task_id,
        public ?int $user_id = null,
        public ?int $id = null,
    ) {}
}