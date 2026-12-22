<?php

namespace App\Mail;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PriceDropNotificationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Product $product,
        public ProductVariant $variant,
        public float $oldPrice,
        public float $newPrice,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Fiyat Düştü! Favorinizdeki {$this->product->name} şimdi daha uygun!",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.price-drop',
        );
    }
}
