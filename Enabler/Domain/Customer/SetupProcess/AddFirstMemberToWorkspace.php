<?php

declare(strict_types=1);

namespace Enabler\Domain\Customer\SetupProcess;

use Enabler\Domain\Member\Models\Member;
use Enabler\Domain\Role\Models\Role;

class AddFirstMemberToWorkspace
{
    public function __invoke($payload)
    {
        $member = Member::manager()->create([
            'name' => $payload->get('name'),
            'email' => $payload->get('email'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Role::manager()->addAccountOwner($member->id);

        $payload->put('member', $member);

        return $payload;
    }
}
