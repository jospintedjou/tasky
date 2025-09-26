<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class TaskData extends Data
{
    public function __construct(
        public string $title,
        public int $project_id,
        public ?string $description = null,
        public ?int $assigned_to = null,
        public ?string $status = null,
        public ?string $due_date = null,
        public ?int $created_by = null,
        public ?int $id = null,
    ) {}
}