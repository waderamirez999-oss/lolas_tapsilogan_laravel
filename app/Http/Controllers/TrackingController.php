<?php

namespace App\Http\Controllers;

use App\Models\CateringRequest;
use App\Models\Order;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function form()
    {
        return view('track');
    }

    /** The customer proves it is their order with the reference number + phone. */
    public function lookup(Request $request)
    {
        $data = $request->validate([
            'reference' => 'required|string|max:30',
            'phone' => 'required|string|max:30',
        ]);

        $digits = fn (string $s) => preg_replace('/\D/', '', $s);
        $order = Order::find((int) $digits($data['reference']));

        if (! $order || substr($digits($order->phone), -9) !== substr($digits($data['phone']), -9)) {
            return back()->withInput()->withErrors([
                'reference' => 'We could not find an order with that reference and phone number.',
            ]);
        }

        session()->push('tracked', $order->id);

        return redirect()->route('order.track', $order);
    }

    public function show(Order $order)
    {
        $allowed = session('last_order') === $order->id || in_array($order->id, session('tracked', []));
        abort_unless($allowed, 404);

        $order->load('items');

        return view('tracking', [
            'order' => $order,
            'past' => Order::where('phone', $order->phone)->where('id', '!=', $order->id)->where('status', 3)->latest()->take(4)->get(),
            'inquiries' => CateringRequest::where('phone', $order->phone)->latest()->take(3)->get(),
        ]);
    }
}
