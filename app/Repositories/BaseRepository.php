<?php

namespace App\Repositories;

use App\Repositories\Contracts\RepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class BaseRepository implements RepositoryInterface
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    /**
     * Get all resources with optional pagination.
     */
    public function all(array $filters = [], bool $paginate = false, int $perPage = 15): Collection|LengthAwarePaginator
    {
        $query = $this->model->newQuery();

        // Apply filters
        $query = $this->applyFilters($query, $filters);

        return $paginate ? $query->paginate($perPage) : $query->get();
    }

    /**
     * Find resource by ID.
     */
    public function findById(int $id): ?Model
    {
        return $this->model->find($id);
    }

    /**
     * Find resource by specific field.
     */
    public function findBy(string $field, $value): ?Model
    {
        return $this->model->where($field, $value)->first();
    }

    /**
     * Create new resource.
     */
    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    /**
     * Update resource by ID.
     */
    public function update(int $id, array $data): bool
    {
        return $this->model->where('id', $id)->update($data);
    }

    /**
     * Delete resource by ID.
     */
    public function delete(int $id): bool
    {
        return $this->model->destroy($id) > 0;
    }

    /**
     * Get resources by specific criteria.
     */
    public function getBy(array $criteria, bool $paginate = false, int $perPage = 15): Collection|LengthAwarePaginator
    {
        $query = $this->model->newQuery();

        foreach ($criteria as $field => $value) {
            if (is_array($value)) {
                $query->whereIn($field, $value);
            } else {
                $query->where($field, $value);
            }
        }

        return $paginate ? $query->paginate($perPage) : $query->get();
    }

    /**
     * Apply filters to query (to be implemented by child classes).
     */
    protected function applyFilters($query, array $filters)
    {
        return $query;
    }
}