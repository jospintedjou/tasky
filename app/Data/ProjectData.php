<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class ProjectData extends Data
{
    public function __construct(
        public string $title,
        public ?string $description = null,
        public ?string $start_date = null,
        public ?string $end_date = null,
        public ?int $created_by = null,
        public ?int $id = null,
    ) {}
}