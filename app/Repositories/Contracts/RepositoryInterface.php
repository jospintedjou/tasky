<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

interface RepositoryInterface
{
    /**
     * Get all resources with optional pagination.
     */
    public function all(array $filters = [], bool $paginate = false, int $perPage = 15): Collection|LengthAwarePaginator;

    /**
     * Find resource by ID.
     */
    public function findById(int $id): ?Model;

    /**
     * Find resource by specific field.
     */
    public function findBy(string $field, $value): ?Model;

    /**
     * Create new resource.
     */
    public function create(array $data): Model;

    /**
     * Update resource by ID.
     */
    public function update(int $id, array $data): bool;

    /**
     * Delete resource by ID.
     */
    public function delete(int $id): bool;

    /**
     * Get resources by specific criteria.
     */
    public function getBy(array $criteria, bool $paginate = false, int $perPage = 15): Collection|LengthAwarePaginator;
}