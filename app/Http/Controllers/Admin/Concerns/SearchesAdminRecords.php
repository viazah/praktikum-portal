<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

trait SearchesAdminRecords
{
    /**
     * @param  array<int, string>  $columns
     */
    protected function searchAndPaginate(Builder $query, Request $request, array $columns, int $perPage = 10): LengthAwarePaginator
    {
        $term = trim((string) $request->query('q', ''));

        if ($term !== '') {
            $query->where(function (Builder $search) use ($columns, $term): void {
                foreach ($columns as $index => $column) {
                    $method = $index === 0 ? 'whereLike' : 'orWhereLike';
                    $search->{$method}($column, '%'.$term.'%', false);
                }
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }
}
