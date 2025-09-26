<?php

namespace App\Repositories\Contracts;

use App\Models\User;
use App\Repositories\Contracts\RepositoryInterface;

interface UserRepositoryInterface extends RepositoryInterface
{
    /**
     * Find user by email.
     */
    public function findByEmail(string $email): ?User;

    /**
     * Get users by role.
     */
    public function getByRole(string $role, bool $paginate = false, int $perPage = 15);
}