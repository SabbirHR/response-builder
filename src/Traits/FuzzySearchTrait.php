<?php

namespace Sabbir\ResponseBuilder\Traits;

use Spatie\QueryBuilder\QueryBuilder as SpatieQueryBuilder;

trait FuzzySearchTrait
{
    private function applyFuzzySearch(SpatieQueryBuilder $query, string $term): SpatieQueryBuilder
    {
        $columns = property_exists($this->model, 'searchable_attributes')
            ? $this->model->searchable_attributes : [];

        $searchTerm = '%' . $term . '%';
        $eloquentBuilder = $query->getEloquentBuilder();

        $eloquentBuilder->where(function ($q) use ($columns, $searchTerm) {
            collect($columns)->each(function ($column) use ($q, $searchTerm) {
                if (is_array($column)) {
                    $concat = collect($column)
                        ->map(fn($field) => "IFNULL($field, '')")
                        ->implode(", ' ', ");
                    $q->orWhereRaw("LOWER(CONCAT($concat)) LIKE ?", [$searchTerm]);
                    return;
                }

                str_contains($column, '.')
                    ? $q->orWhereHas(explode('.', $column, 2)[0], function ($qr) use ($column, $searchTerm) {
                        [, $field] = explode('.', $column, 2);
                        $qr->whereRaw("LOWER($field) LIKE ?", [$searchTerm]);
                    })
                    : $q->orWhereRaw("LOWER($column) LIKE ?", [$searchTerm]);
            });
        });

        return $query;
    }
}
