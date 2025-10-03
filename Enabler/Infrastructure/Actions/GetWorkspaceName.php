<?php

declare(strict_types=1);

namespace Enabler\Infrastructure\Actions;

use Enabler\Infrastructure\Contracts\Actionable;

class GetWorkspaceName implements Actionable
{
    public static function handle(...$payload): string
    {
        [$id] = $payload;

        return  config('enabler.db.workspace.prefix').str_replace('-', '_', $id);
    }
}
