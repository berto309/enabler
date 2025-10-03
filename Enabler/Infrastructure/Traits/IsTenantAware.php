<?php declare(strict_types = 1);
namespace Enabler\Infrastructure\Traits;

use Enabler\Domain\Workspace\Models\Workspace;
use Illuminate\Support\Arr;
use Enabler\Infrastructure\Actions\Action;
use Enabler\Infrastructure\Helpers\DatabaseHelper;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Makes commands tenant aware
 */
trait IsTenantAware
{

    public function __construct()
    {
        parent::__construct();

    }


    public function makeAppTenantAware($workspaceID)
    {
        $name = Action::getWorkspaceName(strval($workspaceID));

        if (DatabaseHelper::exists(strval($workspaceID))) {

            DatabaseHelper::disconnect();
            DatabaseHelper::connect(strval($workspaceID));

        }else {
            $this->error(sprintf('%s can not be found.', $name));
        }
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $tenantIds = Arr::wrap($this->option('workspace'));

        $workspaceQuery =  Workspace::query()
            ->when(! blank($tenantIds), fn ($query) => $query->whereIn('id', $tenantIds));

            if ($workspaceQuery->count() === 0) {
                $this->error('No workspace(s) found.');

                return -1;
            }

            return $workspaceQuery
            ->cursor()
            ->map(function ($workspace) {
               $this->makeAppTenantAware($workspace->id);
               return (int) $this->laravel->call([$this, 'handle']);
            })
            ->sum();
    }
}


