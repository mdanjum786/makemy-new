<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

/**
 * Sent to a newly created user after internship enquiry.
 * Contains login credentials and a link to set/confirm password.
 */
class InternshipWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User   $user,
        public string $rawPassword,
        public string $paymentUrl
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Welcome to MakeMyCareers – Complete Your Internship Enrolment');
    }

    public function content(): Content
    {
        return new Content(view: 'mail.internship-welcome');
    }
}
