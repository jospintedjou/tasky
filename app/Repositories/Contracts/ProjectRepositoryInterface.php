<?php

namespace App\Repositories\Contracts;

use App\Models\Project;
use App\Repositories\Contracts\RepositoryInterface;

interface ProjectRepositoryInterface extends RepositoryInterface
{
    /**
     * Get projects created by specific user.
     */
    public function getByCreator(int $userId, bool $paginate = false, int $perPage = 15);

    /**
     * Get projects with tasks count.
     */
    public function getWithTasksCount(bool $paginate = false, int $perPage = 15);
}