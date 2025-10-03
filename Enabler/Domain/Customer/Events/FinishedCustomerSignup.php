<?php

namespace Enabler\Domain\Customer\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FinishedCustomerSignup
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public array $payload;

    /**
     * Create a new event instance.
     *
     * @param  mixed  $customerInfo
     */
    public function __construct($customerInfo)
    {
        $this->payload = $customerInfo;
    }
}
