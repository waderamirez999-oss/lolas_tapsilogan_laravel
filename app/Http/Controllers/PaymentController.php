<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Setting;
use App\Services\Notifier;
use Illuminate\Http\Request;

/** GCash QR payment: the customer scans Lola's QR, pays, then sends the reference number. */
class PaymentController extends Controller
{
    private function guard(Order $order): void
    {
        abort_unless(session('last_order') === $order->id, 404);
    }

    public function show(Order $order)
    {
        $this->guard($order);

        if ($order->payment_status !== 'unpaid') {
            return redirect()->route('order.confirmation', $order);
        }

        $qr = Setting::get('gcash_qr');

        return view('pay', [
            'order' => $order,
            'qrUrl' => $qr ? asset('storage/' . $qr) : null,
            'gcashName' => Setting::get('gcash_name'),
            'gcashNumber' => Setting::get('gcash_number'),
        ]);
    }

    public function submit(Request $request, Order $order)
    {
        $this->guard($order);

        if ($order->payment_status !== 'unpaid') {
            return redirect()->route('order.confirmation', $order);
        }

        // Keep digits only, so "1234 567 8901" works.
        $request->merge(['reference' => preg_replace('/\D/', '', (string) $request->input('reference'))]);

        $data = $request->validate([
            'reference' => 'required|digits_between:10,20|unique:orders,payment_ref',
            'proof' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'reference.unique' => 'That reference number was already used on another order.',
            'reference.digits_between' => 'Enter the GCash reference number (10 to 20 digits).',
        ]);

        $path = $request->file('proof') ? $request->file('proof')->store('proofs', 'local') : null;

        $order->update([
            'payment_status' => 'verifying',
            'payment_ref' => $data['reference'],
            'payment_proof' => $path,
        ]);

        Notifier::orderPlaced($order);

        return redirect()->route('order.confirmation', $order)
            ->with('status', 'Thank you! We received your GCash details. Your receipt was sent to your email.');
    }

    /** Customer changes their mind and pays when the food arrives. */
    public function cod(Order $order)
    {
        $this->guard($order);

        if ($order->payment_status === 'unpaid') {
            $order->update(['payment' => OrderController::COD, 'payment_status' => 'pay_on_pickup']);
            Notifier::orderPlaced($order);
        }

        return redirect()->route('order.confirmation', $order);
    }
}
