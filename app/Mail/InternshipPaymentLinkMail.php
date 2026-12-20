<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;
use App\Models\InternshipProgram;

/**
 * Sent to an existing user after internship enquiry,
 * containing a payment link to complete enrolment.
 */
class InternshipPaymentLinkMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User               $user,
        public InternshipProgram  $program,
        public string             $paymentUrl
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Complete Your Internship Enrolment – Payment Link Inside');
    }

    public function content(): Content
    {
        return new Content(view: 'mail.internship-payment-link');
    }
}
