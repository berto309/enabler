<?php

namespace App\Providers;

use Enabler\Domain\Customer\Events\Alert;
use Enabler\Domain\Customer\Events\FailedCustomerSignup;
use Enabler\Domain\Customer\Events\FinishedCustomerSignup;
use Enabler\Domain\Customer\Events\StartCustomerSignup;
use Enabler\Domain\Customer\Listeners\CreateNewCustomer;
use Enabler\Domain\Customer\Listeners\SendCustomerAlert;
use Enabler\Domain\Customer\Listeners\SendCustomerWelcomeEmail;
use Enabler\Domain\Customer\Listeners\SendEmail;
use Enabler\Domain\Customer\Listeners\SendSuperAdminAlert;
use Enabler\Domain\Customer\Listeners\SendSuperAdminEmail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        // Registered::class => [
        //     SendEmailVerificationNotification::class,
        // ],

        StartCustomerSignup::class => [
            CreateNewCustomer::class,
        ],

        FailedCustomerSignup::class => [
            SendCustomerAlert::class,
            SendSuperAdminAlert::class,
        ],

        FinishedCustomerSignup::class => [
            SendCustomerWelcomeEmail::class,
            SendSuperAdminEmail::class,
        ],

        Alert::class => [
            SendEmail::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     *
     * @return bool
     */
    public function shouldDiscoverEvents()
    {
        return false;
    }
}
