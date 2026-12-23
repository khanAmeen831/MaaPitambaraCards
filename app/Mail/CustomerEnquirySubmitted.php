<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;

class CustomerEnquirySubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $type,
        public array $details,
        public bool $forOwner,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->forOwner
                ? 'New '.$this->enquiryLabel().' at '.Carbon::now()->format('Y-m-d H:i:s')
                : 'We received your '.$this->enquiryLabel().' at '.Carbon::now()->format('Y-m-d H:i:s'),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.customer-enquiry',
            with: [
                'type' => $this->type,
                'enquiryLabel' => $this->enquiryLabel(),
                'details' => $this->details,
                'forOwner' => $this->forOwner,
            ],
        );
    }

    private function enquiryLabel(): string
    {
        return match ($this->type) {
            'contact' => 'contact enquiry',
            'quote' => 'quote request',
            default => throw new \InvalidArgumentException('Unsupported enquiry type.'),
        };
    }
}
