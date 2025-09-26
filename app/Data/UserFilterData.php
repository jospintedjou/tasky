<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class UserFilterData extends Data
{
    public function __construct(
        public ?string $role = null,
        public ?string $search = null,
        public ?string $email = null,
        public ?string $name = null,
        public ?bool $active = null,
    ) {}
}