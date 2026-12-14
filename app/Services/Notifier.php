<?php

namespace App\Services;

use App\Mail\Notice;
use App\Mail\OrderReceipt;
use App\Models\CateringRequest;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/** Sends the emails. A failed email never breaks an order. */
class Notifier
{
    private static function send(?string $to, $mailable): void
    {
        if (! $to) {
            return;
        }
        try {
            Mail::to($to)->send($mailable);
        } catch (\Throwable $e) {
            Log::warning('Mail failed: ' . $e->getMessage());
        }
    }

    /** Receipt right after ordering (pay on pickup) or after the GCash reference is sent. */
    public static function orderPlaced(Order $order): void
    {
        $order->loadMissing('items');
        $headline = $order->payment_status === 'verifying'
            ? 'Order received. We are verifying your GCash payment.'
            : 'Order received! Kain na po tayo!';

        self::send($order->email, new OrderReceipt($order, $headline));
    }

    /** Sent when the admin confirms the GCash payment: the official receipt. */
    public static function paymentVerified(Order $order): void
    {
        $order->loadMissing('items');
        self::send($order->email, new OrderReceipt($order, 'Payment received. Thank you!'));
    }

    public static function paymentRejected(Order $order): void
    {
        self::send($order->email, new Notice(
            "We could not verify payment for {$order->reference}",
            'We could not verify your GCash payment',
            [
                "We could not match the GCash reference number you sent for order {$order->reference}.",
                'Please call the kitchen at +63 917 000 0000 with your correct reference number, or place a new order.',
            ]
        ));
    }

    /** Status 2 = ready. Only this step sends an email. */
    public static function orderStatus(Order $order): void
    {
        if ($order->status !== 2) {
            return;
        }
        $where = $order->type === 'Pickup' ? 'ready for pickup at Window 1' : 'packed and ready for the rider';
        self::send($order->email, new Notice("Order {$order->reference} is ready", 'Your order is ready!', ["Your order {$order->reference} is {$where}. Kain na po!"]));
    }

    public static function cateringReceived(CateringRequest $req): void
    {
        self::send($req->email, new Notice(
            "Catering request {$req->reference} received",
            "Salamat po, {$req->customer}!",
            [
                "{$req->event_type} · {$req->pax} guests · " . $req->event_date->format('M j, Y'),
                'Estimated total: PHP ' . number_format($req->total, 2),
                'Lola will send your official quotation within 24 hours.',
            ]
        ));
    }

    public static function cateringConfirmed(CateringRequest $req): void
    {
        self::send($req->email, new Notice(
            "Catering {$req->reference} confirmed",
            'Your booking is confirmed!',
            [
                "{$req->event_type} on " . $req->event_date->format('M j, Y') . " · {$req->pax} guests",
                'Confirmed total: PHP ' . number_format($req->total, 2),
                'A 30% deposit confirms the date. We will call you to arrange it.',
            ]
        ));
    }
}
