<?php

namespace Enabler\Domain\Customer\SetupProcess;

use Enabler\Domain\Workspace\Models\Workspace;
use Illuminate\Support\Facades\Artisan;

class SetupCustomerWorkspace
{
    public function __invoke($payload)
    {
        $exitCode = Artisan::call('migrate:workspaces', [
            'customerID' => $payload->get('customer')->id,
        ]);

        if (0 === $exitCode) {
            $workspace = Workspace::manager()->create([
                'customer_id' => $payload->get('customer')->id,
                'name' => $payload->get('customer')->name.' Workspace',
                'sub' => $payload->get('sub'),
            ]);

            $payload->put('workspace', $workspace);

            return $payload;
        }

        return false;
    }
}
