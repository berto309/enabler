<?php

declare(strict_types=1);

namespace Enabler\Infrastructure\Builder;

use Illuminate\Database\Eloquent\Builder;

class ModelBuilder extends Builder
{
    protected Builder $builder;

    public function searchable(string $searchTerm = null, array $searchFields = []): ModelBuilder
    {
        if ($searchTerm || count($searchFields)) {
            return $this->where(function ($query) use ($searchTerm, $searchFields): void {
                $count = 0;
                $query->where($searchFields[$count], 'LIKE', '%'.$searchTerm.'%');
                while (++$count < count($searchFields)) {
                    $query->orWhere($searchFields[$count], 'LIKE', '%'.$searchTerm.'%');
                }
            });
        }

        return $this;
    }

    public function orderable(?string $column = null, string $direction = 'asc'): ModelBuilder
    {
        if ($column) {
            $this->orderBy($column, $direction);
        }

        return $this;
    }
}
