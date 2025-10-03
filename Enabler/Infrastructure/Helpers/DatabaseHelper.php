<?php

declare(strict_types=1);

namespace Enabler\Infrastructure\Helpers;

use Enabler\Infrastructure\Actions\Action;
use Illuminate\Queue\Events\JobProcessing;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DatabaseHelper
{

    /**
     * Check whether a workspace database exists
     *
     * @param string $id
     * @return boolean
     */
    public static function exists(string $id): bool
    {
        $name = Action::getWorkspaceName($id);

        $result = DB::select("SHOW DATABASES LIKE '{$name}'");


        return ! empty($result);
    }

    /**
     * Create a new database for a workspace
     *
     * @param string $id
     * @return boolean
     */
    public static function create(string $id): bool
    {
        $name = Action::getWorkspaceName($id);

        return DB::statement("CREATE DATABASE {$name};");
    }


    /**
     * Delete a workspace database
     *
     * @param string $id
     * @return boolean
     */
    public static function drop(string $id): bool
    {
        $name = Action::getWorkspaceName($id);

        return DB::statement("DROP DATABASE {$name};");
    }

    /**
     * Get all workspaces in the system
     *
     * @param string $prefix
     * @return Collection|null
     */
    public static function allSpaces(string $prefix): ?Collection
    {
        return collect(DB::select("SHOW DATABASES LIKE '{$prefix}%'"))
            ->flatMap(fn ($item) => collect($item)->flatten())
            ->reject(fn ($item) => $item == config('path.db.shared.name'))
            ->map(fn ($item) => str_replace($prefix, '', $item));
    }

    /**
     * Connect to the current workspace database
     *
     * @param string $id
     * @return void
     */
    public static function connect(string|int $id): void
    {
        $name = Action::getWorkspaceName(strval($id));

        self::connectionConfigure($name);

        app('queue')->createPayloadUsing(fn () => ['workspace_id ' => $name]);
        app('events')->listen(JobProcessing::class, function ($event): void {
            if (isset($event->job->payload()['workspace_id'])) {
                self::connectionConfigure($event->job->payload()['workspace_id']);
            }
        });

    }

    /**
     * Close connection on a workspace database
     *
     * @return void
     */
    public static function disconnect(): void
    {
        DB::disconnect('workspace');
        DB::purge('workspace');
    }

    /**
     * Configure the current workspace config values
     *
     * @param string $name
     * @return void
     */
    public static function connectionConfigure(string $name): void
    {
        config([
            'auth.defaults.guard' => config('enabler.db.workspace.guard'), // this guard should exist in config/auth.php
            'auth.defaults.passwords' => config('enabler.db.workspace.passwords'),
            'database.connections.workspace.database' => $name,
            'database.redis.default.database' => $name,
            'database.redis.cache.database' => $name.'_cache',
            'enabler.paths.db.workspace.name' => $name,
            'session.files' => storage_path('framework/sessions/'.$name),
            'cache.prefix' => $name,
            'filesystem.disks.local.root' => storage_path('app/'.$name),
        ]);

        app('cache')->forgetDriver(config('cache.default'));
    }
}
