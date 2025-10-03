<?php

namespace Enabler\Infrastructure\Contracts;

interface Actionable
{
    public static function handle(...$payload);
}
