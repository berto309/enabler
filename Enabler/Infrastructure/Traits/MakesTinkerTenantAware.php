<?php declare(strict_types = 1);
namespace Enabler\Infrastructure\Traits;

use Enabler\Infrastructure\Actions\Action;
use Symfony\Component\Console\Input\InputOption;
use Enabler\Infrastructure\Helpers\DatabaseHelper;

/**
 * Makes tinker switch to the current workspace by Id
 */
trait MakesTinkerTenantAware
{

    private $connection;

    private $workspaceID;


    public function __construct()
    {
        parent::__construct();

    }

    public function handle()
    {
        $workspaceID =  $this->argument('workspaceID');
        $name = Action::getWorkspaceName($workspaceID);

        if (DatabaseHelper::exists($workspaceID)) {

            DatabaseHelper::disconnect();
            DatabaseHelper::connect($workspaceID);

            $this->info(sprintf("Running tinker on %s", $name));
            $this->call('tinker');

        }else {
            $this->error(sprintf('%s can not be found.', $name));
        }

    }

    protected function getOptions(): array
    {
        return array_merge([$this->getWorkspaceOptions()], parent::getOptions());
    }

    protected function getWorkspaceOptions(): array
    {
        return ['workspaceID', null, InputOption::VALUE_REQUIRED,'The workspaceID is required.', null];
    }
}


