<?php

namespace App\Mail;

use App\Models\Enquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Sent to the person who filled in the enquiry form, so they know it arrived. */
class EnquiryConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Enquiry $enquiry) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Thanks for your enquiry | Sail Through Driving School',
            replyTo: [new Address(config('sailthrough.enquiry_to'), config('app.name'))],
        );
    }

    public function content(): Content
    {
        return new Content(html: 'mail.confirmation-html', text: 'mail.confirmation');
    }
}
