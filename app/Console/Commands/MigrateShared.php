<?php

namespace App\Console\Commands;

use Enabler\Infrastructure\Helpers\MigrationHelper;
use Illuminate\Console\Command;

class MigrateShared extends Command
{
    protected $signature = 'migrate:shared';

    protected $description = 'Runs all the migrations for any shared databases';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle(): void
    {
        $migrationHelper = (new MigrationHelper(['--no-interaction' => true]));

        $this->call('migrate', $migrationHelper->getOptions(shared: true, workspace: true));
        $this->call('migrate', $migrationHelper->getOptions(shared: true));
    }
}
