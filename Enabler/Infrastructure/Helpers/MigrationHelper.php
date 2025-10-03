<?php

namespace Enabler\Infrastructure\Helpers;

class MigrationHelper
{
    public function __construct(private array $options = [])
    {
    }

    public function getOptions(bool $shared = false, bool $workspace = false): array
    {
        return array_merge($this->options, [
            '--step' => true,
            '--force' => true,
            '--path' => $this->path(shared: $shared, workspace: $workspace),
        ]);
    }

    public function path(bool $workspace = false, bool $shared = false)
    {
        $path = config('enabler.db.migration_folder');
        $path .= '/';
        $path .= $workspace ? config('enabler.namespaces.workspace') : config('enabler.namespaces.appspace');
        $path .= '/';
        $path .= $shared ? config('enabler.db.shared.migration_path') : config('enabler.db.workspace.migration_path');

        return $path;
    }
}
