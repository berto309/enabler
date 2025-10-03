<?php

namespace Enabler\Domain\Customer\Listeners;

use Enabler\Domain\Customer\Events\FailedCustomerSignup;

class SendSuperAdminAlert
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
    }

    /**
     * Handle the event.
     */
    public function handle(FailedCustomerSignup $event): void
    {
    }
}
