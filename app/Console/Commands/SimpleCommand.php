<?php

namespace App\Console\Commands;

use Enabler\Infrastructure\Traits\IsTenantAware;
use Illuminate\Console\Command;

class SimpleCommand extends Command
{
    use IsTenantAware;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:simple-command {--workspace=*}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        \App\Models\Post::create(['title' => config('database.connections.workspace.database')]);
    }
}
