<?php

namespace Enabler\Domain\Customer\Listeners;

use Enabler\Domain\Customer\Events\Alert;

class SendEmail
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
    public function handle(Alert $event): void
    {
    }
}
