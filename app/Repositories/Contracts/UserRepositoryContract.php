<?php

namespace App\Repositories\Contracts;

use App\Models\User;

interface UserRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Find user by email.
     */
    public function findByEmail(string $email): ?User;

    /**
     * Get users by role.
     */
    public function getUsersByRole(string $role, int $perPage = 15);

    /**
     * Search users with filters.
     */
    public function searchUsers(array $filters, int $perPage = 15);
}