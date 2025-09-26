<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class TaskFilterData extends Data
{
    public function __construct(
        public ?string $status = null,
        public ?int $project_id = null,
        public ?int $assigned_to = null,
        public ?string $due_date = null,
        public ?string $search = null,
        public ?string $title = null,
    ) {}
}