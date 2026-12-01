<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewsletterSignup extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param string $email       The address that signed up
     * @param string $sourcePage  The page the form was submitted from
     */
    public function __construct(public string $email, public string $sourcePage = '') {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [$this->email],
            subject: "New newsletter sign-up: {$this->email}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.newsletter-signup');
    }
}
