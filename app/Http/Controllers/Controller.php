<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

abstract class Controller
{
    use AuthorizesRequests;

    protected function applySort(
        Builder|Relation $query,
        Request $request,
        string $nameColumn = 'title',
        string $defaultColumn = 'created_at',
        string $defaultDirection = 'desc',
    ): Builder|Relation {
        return match ($request->query('sort')) {
            'latest' => $query->orderByDesc('created_at'),
            'oldest' => $query->orderBy('created_at'),
            'name_asc' => $query->orderBy($nameColumn),
            'name_desc' => $query->orderByDesc($nameColumn),
            default => $query->orderBy($defaultColumn, $defaultDirection),
        };
    }
}
