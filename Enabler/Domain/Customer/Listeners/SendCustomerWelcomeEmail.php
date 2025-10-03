<?php

namespace Enabler\Domain\Customer\Listeners;

use Enabler\Domain\Customer\Events\FinishedCustomerSignup;

class SendCustomerWelcomeEmail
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
    public function handle(FinishedCustomerSignup $event): void
    {
    }
}
