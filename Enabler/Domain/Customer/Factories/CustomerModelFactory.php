<?php declare(strict_types=1);
namespace Enabler\Domain\Customer\Factories;


use Enabler\Domain\Customer\Models\Customer;
use Enabler\Domain\Customer\Enums\CustomerStatus;
use Enabler\Infrastructure\Factory\ModelFactory;

class CustomerModelFactory extends ModelFactory
{
    public function subscribe(Customer $customer, array $subscription): void
    {
        $subscription = collect($subscription);

        // try {
        //     $customer->newSubscription(config('pricing.plan.test'), $subscription->get('plan'))
        //         ->create(
        //             $subscription->get('method'),
        //             $subscription->get('options')
        //         );
        // } catch (PaymentActionRequired | PaymentFailure $e) {
        //     throw new SubscriptionUpdateFailure('Unable to subscribe due to Payment Failure');
        // }
    }

    public function markAsActive(): void
    {
        // $this->builder->update(['status' => CustomerStatus::ACTIVE]);
    }
}
