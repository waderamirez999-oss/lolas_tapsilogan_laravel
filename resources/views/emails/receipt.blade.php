<!DOCTYPE html>
<html>
<body style="margin:0;background:#FFF1EC;font-family:Arial,Helvetica,sans-serif;color:#3E2A24;">
<table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:24px;">
<table width="540" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:14px;overflow:hidden;">
    <tr><td style="background:#B5321F;color:#ffffff;padding:18px 24px;">
        <div style="font-size:20px;font-weight:bold;">Lola's Tapsilogan</div>
        <div style="font-size:12px;opacity:.8;">Poblacion, Tayug, Pangasinan</div>
    </td></tr>
    <tr><td style="padding:24px;">
        <h2 style="margin:0 0 6px;font-size:20px;">{{ $headline }}</h2>
        <p style="margin:0 0 16px;font-size:13px;color:#7a6a64;">Hi {{ $order->customer }}, here is your receipt.</p>

        <table width="100%" cellpadding="6" cellspacing="0" style="font-size:13px;background:#FDE8E0;border-radius:10px;margin-bottom:16px;">
            <tr><td><b>Order</b></td><td align="right">{{ $order->reference }}</td></tr>
            <tr><td><b>Date</b></td><td align="right">{{ $order->created_at->format('M j, Y · g:i A') }}</td></tr>
            <tr><td><b>{{ $order->type }}</b></td><td align="right">{{ $order->type === 'Pickup' ? 'Tayug Main Kitchen, Window 1' : $order->address }}</td></tr>
            <tr><td><b>Payment</b></td><td align="right">{{ $order->payment }} · {{ $order->payment_label }}</td></tr>
            @if($order->payment_ref)<tr><td><b>GCash ref no.</b></td><td align="right">{{ $order->payment_ref }}</td></tr>@endif
        </table>

        <table width="100%" cellpadding="6" cellspacing="0" style="font-size:13px;border-collapse:collapse;">
            @foreach($order->items as $item)
                <tr style="border-bottom:1px solid #F3D9CF;">
                    <td>{{ $item->qty }} × {{ $item->name }}</td>
                    <td align="right" style="white-space:nowrap;">₱{{ number_format($item->price * $item->qty, 2) }}</td>
                </tr>
            @endforeach
            <tr><td style="color:#7a6a64;">Subtotal</td><td align="right">₱{{ number_format($order->subtotal, 2) }}</td></tr>
            @if($order->discount > 0)<tr><td style="color:#2E7D32;">Promo</td><td align="right" style="color:#2E7D32;">-₱{{ number_format($order->discount, 2) }}</td></tr>@endif
            <tr><td style="color:#7a6a64;">{{ $order->type === 'Delivery' ? 'Delivery fee' : 'Pickup handling fee' }}</td><td align="right">{{ $order->fee > 0 ? '₱' . number_format($order->fee, 2) : 'FREE' }}</td></tr>
            <tr><td style="font-size:16px;font-weight:bold;padding-top:12px;">Total</td><td align="right" style="font-size:20px;font-weight:bold;color:#B5321F;padding-top:12px;">₱{{ number_format($order->total, 2) }}</td></tr>
        </table>

        <p style="margin:20px 0 0;"><a href="{{ route('track.form') }}" style="background:#B5321F;color:#ffffff;text-decoration:none;padding:10px 22px;border-radius:24px;font-size:14px;display:inline-block;">Track my order</a></p>
        <p style="font-size:11px;color:#7a6a64;margin-top:16px;">Use reference {{ $order->reference }} and your mobile number to track your order.</p>
    </td></tr>
</table>
</td></tr></table>
</body>
</html>
