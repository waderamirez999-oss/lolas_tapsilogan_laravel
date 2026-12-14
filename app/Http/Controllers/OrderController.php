<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Notifier;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public const GCASH = 'GCash (Scan QR)';
    public const COD = 'Cash on Pickup / COD';

    public function create()
    {
        if (Cart::count() === 0) {
            return redirect()->route('menu')->with('status', 'Your tray is empty. Add some dishes first.');
        }

        return view('order', [
            'lines' => Cart::lines(),
            'subtotal' => Cart::subtotal(),
            'discount' => Cart::discount(),
            'fee' => config('lolas.delivery_fee'),
            'payments' => config('lolas.payments'),
        ]);
    }

    public function store(Request $request)
    {
        if (Cart::count() === 0) {
            return redirect()->route('menu');
        }

        $data = $request->validate([
            'customer' => 'required|string|max:120',
            'phone' => 'required|string|max:30',
            'email' => 'required|email|max:120', // the receipt is emailed here
            'type' => ['required', Rule::in(['Pickup', 'Delivery'])],
            'address' => 'required_if:type,Delivery|nullable|string|max:300',
            'payment' => ['required', Rule::in(config('lolas.payments'))],
            'notes' => 'nullable|string|max:500',
        ]);

        $order = DB::transaction(function () use ($data) {
            $subtotal = Cart::subtotal();
            $discount = Cart::discount();
            $fee = $data['type'] === 'Delivery' ? (float) config('lolas.delivery_fee') : 0.0;

            $order = Order::create($data + [
                'subtotal' => $subtotal,
                'discount' => $discount,
                'fee' => $fee,
                'total' => $subtotal - $discount + $fee,
                'status' => 0,
                'payment_status' => 'unpaid',
            ]);

            foreach (Cart::lines() as $line) {
                $label = $line['name'] . ($line['options'] ? ' (' . implode(', ', $line['options']) . ')' : '');
                $order->items()->create([
                    'dish_id' => $line['dish_id'],
                    'name' => $label,
                    'qty' => $line['qty'],
                    'price' => $line['unit'],
                ]);
            }

            return $order;
        });

        Cart::clear();
        session(['last_order' => $order->id]);

        // GCash: show the QR code page first.
        if ($order->payment === self::GCASH) {
            return redirect()->route('order.pay', $order);
        }

        // Cash on pickup/delivery: the order goes to the kitchen and the receipt is emailed now.
        $order->update(['payment_status' => 'pay_on_pickup']);
        Notifier::orderPlaced($order);

        return redirect()->route('order.confirmation', $order);
    }

    public function confirmation(Order $order)
    {
        // Only the person who just placed the order can open this page.
        abort_unless(session('last_order') === $order->id, 404);

        return view('confirmation', ['order' => $order->load('items')]);
    }
}
