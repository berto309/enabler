<?php

namespace Enabler\Domain\Customer\SetupProcess;

use Enabler\Domain\Customer\Models\Customer;
use Laravel\Cashier\Exceptions\SubscriptionUpdateFailure;

class SubscribeCustomer
{
    public function __invoke($payload)
    {
        // try {
        //     $subscribedCustomer = Customer::manager()->subscribe($payload->get('customer'), [
        //         'plan' => $payload->get('plan'),
        //         'method' => $payload->get('payment_method'),
        //         'options' => [
        //             'name' => $payload->get('customer')->name,
        //             'email' => $payload->get('email'),
        //             'address' => [
        //                 'line1' => $payload->get('line1'),
        //                 'line2' => $payload->get('line2'),
        //                 'city' => $payload->get('city'),
        //                 'state' => $payload->get('state'),
        //                 'postal_code' => $payload->get('postal_code'),
        //             ],
        //         ],
        //     ]);
        // }
        // catch (SubscriptionUpdateFailure $e) {
        //     dd($e->getMessage());
        //     // event('Payment Failure...');
        //     // CustomerRepository::factory($subscribedCustomer)->markAsInactive();

        //     return false;
        // }

        // Customer::manager($subscribedCustomer)->markAsActive();

        return $payload;
    }
}
