<?php

namespace Enabler\Domain\Customer\Listeners;

use Illuminate\Support\Facades\Mail;
use App\Mail\NewWorkspaceCreatedMail;
use Illuminate\Support\Facades\Pipeline;
use Illuminate\Contracts\Queue\ShouldQueue;
use Enabler\Domain\Customer\Mails\NewCustomerMail;
use Enabler\Domain\Customer\SetupProcess\AddCustomer;
use Enabler\Domain\Customer\Events\StartCustomerSignup;
use Enabler\Domain\Customer\Events\FailedCustomerSignup;
use Enabler\Domain\Customer\SetupProcess\SubscribeCustomer;
use Enabler\Domain\Customer\SetupProcess\SetupCustomerWorkspace;
use Enabler\Domain\Customer\SetupProcess\AddFirstMemberToWorkspace;
use Enabler\Domain\Customer\Exceptions\CustomerRegistrationException;

class CreateNewCustomer implements ShouldQueue
{
    public $queue = 'general';

    /**
     * Create the event listener.
     */
    public function __construct()
    {
    }

    /**
     * Handle the event.
     */
    public function handle(StartCustomerSignup $event): void
    {
        $payload = collect($event->payload);

        try {
        $pipeData = Pipeline::send($payload)
            ->through([
                AddCustomer::class,
                // SubscribeCustomer::class,
                SetupCustomerWorkspace::class,
                AddFirstMemberToWorkspace::class
            ])->thenReturn();

        } catch (CustomerRegistrationException $e) {
                event(new FailedCustomerSignup(['message' => $e->getMessage(), 'request_data' => $event->payload]));
        }

        Mail::to($payload->get('email'))->send(new NewCustomerMail($pipeData));
        Mail::to(config('mail.from'))->send(new NewWorkspaceCreatedMail($payload->get('name'), $payload('email')));
    }
}
