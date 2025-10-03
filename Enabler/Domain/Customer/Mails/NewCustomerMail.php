<?php

namespace Enabler\Domain\Customer\Mails;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewCustomerMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public  $link;

    public $queue = 'system-email';

    public $payload;
    /**
     * Create a new message instance.
     */
    public function __construct($payload)
    {
        $this->payload = collect($payload);

        $this->link = route('member.validate', [
            'customerID' => $payload['customer']->id,
            'memberID' => $payload['member']->id,
            'token' => $payload['member']->email_token,
        ]);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome to '. config('app.name'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.new-customer-mail',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
