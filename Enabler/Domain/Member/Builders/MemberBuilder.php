<?php

declare(strict_types=1);

namespace Enabler\Domain\Member\Builders;

use Illuminate\Support\Carbon;
use Enabler\Infrastructure\Builder\ModelBuilder;

class MemberBuilder extends ModelBuilder
{
    /**
     * Get workspace memeber by email
     *
     * @param string $email
     * @return self
     */
    public function byEmail(string $email): self
    {
        $this->where('email', $email);

        return $this;
    }

    /**
     * Check if workspace member can reset password with this token
     *
     * @param string $email
     * @param string $token
     * @return boolean
     */
    public function canResetPassword(string $email, string $token): bool
    {
        $resetter = \DB::table('password_resets')
            ->where('email', $email)
            // ->where('token', $token)
            ->first();
        dd($resetter);
        if (is_null($resetter)) {
            return false;
        }

        $maxTokenTime = Carbon::parse($resetter->created_at)->addHours(1);

        return $maxTokenTime->gte(now());
    }
}
