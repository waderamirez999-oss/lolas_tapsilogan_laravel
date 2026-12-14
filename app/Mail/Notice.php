<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** One simple email layout used for every message the website sends. */
class Notice extends Mailable
{
    public function __construct(
        public string $subjectLine,
        public string $title,
        public array $lines,
        public ?string $url = null,
        public ?string $button = null,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->subjectLine);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.notice');
    }
}
