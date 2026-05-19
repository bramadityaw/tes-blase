<?php

namespace App\Concerns;

use Illuminate\Contracts\Database\Eloquent\Builder;

trait SearchWhereLike
{
    public static function searchFrom(
        array $columns,
        string|null $needle = null,
        Builder|null $query = null,
    ): Builder {
        $query = $query ?? static::query();
        if (!$needle) {
            return $query;
        }
        $like = '%' . $needle . '%';
        return $query->where(function ($q) use ($columns, $like) {
            $q->whereAny($columns, 'LIKE', $like);
        });
    }
}
