<?php declare(strict_types=1);
namespace Enabler\Domain\Workspace\Factories;


use Enabler\Domain\Workspace\Models\Workspace;
use Enabler\Infrastructure\Factory\ModelFactory;

class WorkspaceModelFactory extends ModelFactory
{

    public function attachMembers(Workspace $workspace, array $members, array $additionalData = []): void
    {
        if (empty($additionalData)) {

            $workspace->members()->attach(id: $members);
        }else {
            $workspace->members()->attach(id: $members, attributes: $additionalData);
        }
    }
}
