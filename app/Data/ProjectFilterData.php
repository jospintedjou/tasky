<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class ProjectFilterData extends Data
{
    public function __construct(
        public ?int $created_by = null,
        public ?string $status = null,
        public ?string $search = null,
        public ?string $title = null,
        public ?string $start_date = null,
        public ?string $end_date = null,
    ) {}
}