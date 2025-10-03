<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Enabler\Infrastructure\Helpers\DatabaseHelper;
use Enabler\Infrastructure\Traits\MakesTinkerTenantAware;
use Laravel\Tinker\Console\TinkerCommand;

class EnablerTinkerCommand extends TinkerCommand
{

    use MakesTinkerTenantAware;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'enabler:tinker {workspaceID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make tinker worskpace/tenant aware';
}
