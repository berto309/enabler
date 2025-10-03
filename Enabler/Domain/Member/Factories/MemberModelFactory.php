<?php declare(strict_types=1);
namespace Enabler\Domain\Member\Factories;


use Enabler\Domain\Member\Models\Member;
use Enabler\Infrastructure\Factory\ModelFactory;

class MemberModelFactory extends ModelFactory
{
    public function attachToWorkspace(Member $member, int|array $workspaceID, array $additionalData = []): void
    {
        $member->workspaces()->attach($workspaceID, $additionalData);

        if (empty($additionalData)) {

            $member->workspaces()->attach($workspaceID);
        }else {
            $member->workspaces()->attach($workspaceID, $additionalData);
        }
    }

    public function removeResetToken(string $email): void
    {
        \DB::table('password_resets')->where('email', '=', $email)->delete();
    }

}
