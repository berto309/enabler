<?php

namespace Enabler\Domain\Auth\EnablerSSO\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class PasswordReset extends Mailable implements ShouldQueue
{
    use SerializesModels;

    // public $queue = 'system-email';

    public $workspace;
    public $link;

    /**
     * Create a new message instance.
     *
     * @param mixed $payload
     * @param mixed $workspace
     * @param mixed $email
     * @param mixed $token
     * @param mixed $customerID
     * @param mixed $sub
     */
    public function __construct(public string $email, public string $token, public string $customerID)
    {
        $this->link = route('enabler-sso.password.reset', [
            'token' => $token,
            'email' => $email,
            'customer_id' => $customerID,
        ]);

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Reset Password Notification')->markdown('enabler-sso::email.validation.password_reset', [
            'email' => $this->email
        ]);
    }
}
