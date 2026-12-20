<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use App\Models\InternshipCertificate;
use App\Models\InternshipEnrollment;

class CertificateMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public InternshipCertificate $certificate,
        public InternshipEnrollment  $enrollment
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Internship Certificate – ' . $this->certificate->certificate_number
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.certificate');
    }

    public function attachments(): array
    {
        $path = public_path('assets/certificates/' . $this->certificate->certificate_file);

        if ($this->certificate->certificate_file && file_exists($path)) {
            return [
                Attachment::fromPath($path)
                    ->as('Certificate-' . $this->certificate->certificate_number . '.html')
                    ->withMime('text/html'),
            ];
        }

        return [];
    }
}
