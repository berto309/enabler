<?php

namespace App\Console\Commands;

use Enabler\Infrastructure\Helpers\MigrationHelper;
use Illuminate\Console\Command;

class MakeEnablerMigration extends Command
{
    protected $signature = 'make:enabler-migration
                                {name : The name of your migration file, this should be explicit to what you are doing in this file}
                                {--shared : migration for the shared database}
                                {--workspace : use the workspace migration folder}';

    protected $description = 'Generates a migration file and puts it in the correct path';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle(): void
    {
        $migrationHelper = new MigrationHelper();
        
        $this->call('make:migration', [
            'name' => $this->argument('name'),
            '--path' => $migrationHelper->path(workspace: $this->option('workspace'), shared: $this->option('shared')),
        ]);
    }
}
