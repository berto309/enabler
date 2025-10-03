<?php

declare(strict_types=1);

namespace Enabler\Infrastructure\Actions;

use ReflectionClass;
use Enabler\Infrastructure\Contracts\Actionable;

class GetView implements Actionable
{
    public static function handle(...$payload): string
    {
        [$class] = $payload;

        return config('enabler.views.pages').str_replace(ucfirst(config('enabler.controllers')), '', str_replace('\\', '/', (new ReflectionClass($class))->name));
    }
}
