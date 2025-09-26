<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait CommonQueryScopes
{
    /**
     * Filter records by status.
     *
     * @param Builder $query
     * @param string $status
     * @return Builder
     */
    public function scopeFilterByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * Search records by title.
     *
     * @param Builder $query
     * @param string $title
     * @return Builder
     */
    public function scopeSearchByTitle(Builder $query, string $title): Builder
    {
        return $query->where('title', 'like', '%' . $title . '%');
    }

    /**
     * Search records by name (for models that don't have title).
     *
     * @param Builder $query
     * @param string $name
     * @return Builder
     */
    public function scopeSearchByName(Builder $query, string $name): Builder
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }

    /**
     * Search records by content (for models that have content field).
     *
     * @param Builder $query
     * @param string $content
     * @return Builder
     */
    public function scopeSearchByContent(Builder $query, string $content): Builder
    {
        return $query->where('content', 'like', '%' . $content . '%');
    }

    /**
     * Filter records by date range.
     *
     * @param Builder $query
     * @param string|null $startDate
     * @param string|null $endDate
     * @return Builder
     */
    public function scopeFilterByDateRange(Builder $query, ?string $startDate = null, ?string $endDate = null): Builder
    {
        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }

        return $query;
    }
}