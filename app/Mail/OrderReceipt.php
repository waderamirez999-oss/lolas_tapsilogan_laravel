<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** The receipt emailed to the customer's Gmail. */
class OrderReceipt extends Mailable
{
    public function __construct(public Order $order, public string $headline)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Receipt for order {$this->order->reference} · Lola's Tapsilogan");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.receipt');
    }
}
