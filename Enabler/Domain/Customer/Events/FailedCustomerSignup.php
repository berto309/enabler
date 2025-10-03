<?php

namespace Enabler\Domain\Customer\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FailedCustomerSignup
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public array $payload;

    /**
     * Create a new event instance.
     *
     * @param  mixed  $failMessage
     * @param  mixed  $event
     */
    public function __construct(array ...$customer)
    {
        $this->payload['message'] = $customer['message'];
        $this->payload['customer'] = $customer['request'];
    }
}
