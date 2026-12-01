<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactInquiry extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param array $data  The validated contact form fields
     */
    public function __construct(public array $data) {}

    /**
     * Replying in the inbox goes straight to the person who wrote in.
     */
    public function envelope(): Envelope
    {
        $services = !empty($this->data['services'])
            ? implode(', ', $this->data['services'])
            : 'General Inquiry';

        return new Envelope(
            replyTo: [new Address($this->data['email'], $this->data['name'])],
            subject: "New Inquiry: {$services} | {$this->data['name']}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contact-inquiry');
    }
}
