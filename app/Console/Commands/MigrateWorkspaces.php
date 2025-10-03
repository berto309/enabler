<?php

namespace App\Console\Commands;

use Enabler\Domain\Customer\Models\Customer;
use Enabler\Infrastructure\Helpers\DatabaseHelper;
use Enabler\Infrastructure\Helpers\MigrationHelper;
use Illuminate\Console\Command;

class MigrateWorkspaces extends Command
{
    protected $signature = 'migrate:workspaces {workspaceID?}';

    protected $description = 'Runs all the migrations for one or more workspaces';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle(): void
    {
        if (! $this->argument('workspaceID')) {
            $this->migrateAllWorkspaces();
        }

        if ($this->argument('workspaceID')) {
            $this->migrateWorkspace($this->argument('workspaceID'));
        }
    }

    private function migrateWorkspace(string $workspaceID): void
    {
        if (! DatabaseHelper::exists($workspaceID)) {
            DatabaseHelper::create($workspaceID);
        }

        DatabaseHelper::disconnect();
        DatabaseHelper::connect($workspaceID);

        $migrationHelper = (new MigrationHelper([
            '--no-interaction' => true,
            '--database' => config('enabler.db.workspace.connection'),
        ]));

        $this->call('migrate', $migrationHelper->getOptions(workspace: true));
        $this->call('migrate', $migrationHelper->getOptions());
    }

    private function migrateAllWorkspaces(): void
    {
        Customer::get()->each(function ($customer): void {
            $this->migrateWorkspace($customer->id);
        });
    }
}
