<?php

namespace App\Mail;

use App\Models\Seller;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SellerApplicationStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Seller $seller,
        public string $decision,
        public ?string $reason = null,
    ) {}

    public function envelope(): Envelope
    {
        $subject = $this->decision === 'onayli'
            ? "Tebrikler! {$this->seller->store_name} Satıcı Başvurunuz Onaylandı"
            : "{$this->seller->store_name} Satıcı Başvurunuz Hakkında Bilgilendirme";

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.seller-application-status',
        );
    }
}
