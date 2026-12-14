@extends('layouts.app')

@section('title', "Order Placed · Lola's Tapsilogan")

@section('content')
<section class="max-w-6xl mx-auto px-5 py-8">
    {{-- Header --}}
    <div class="bg-white rounded-2xl p-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex gap-4 items-start">
            <div class="w-11 h-11 rounded-full bg-green-100 text-green-700 flex items-center justify-center text-xl">✓</div>
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-brand">Order Successfully Placed! Kain na po tayo!</h1>
                <p class="text-sm text-black/60 mt-1">Salamat po, {{ $order->customer }}! Our kitchen in Tayug is now firing up your meal.</p>
                <button onclick="window.print()" class="text-xs text-brand underline mt-2">Print receipt</button>
            </div>
        </div>
        <div class="bg-band rounded-xl p-4 text-center">
            <p class="text-[10px] tracking-widest text-black/50">OFFICIAL ORDER REFERENCE</p>
            <p class="text-2xl font-extrabold">{{ $order->reference }}</p>
            <p class="text-[10px] {{ $order->payment_status === 'paid' ? 'text-green-700' : 'text-brand' }}">{{ $order->payment }} · {{ $order->payment_label }}</p>
        </div>
    </div>

    @if($order->payment_status === 'unpaid')
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 mt-6 flex flex-wrap items-center justify-between gap-3">
            <div><p class="font-bold">Payment not completed yet</p><p class="text-xs text-black/60">Your order starts cooking once your GCash payment is verified.</p></div>
            <div class="flex gap-2">
                <a href="{{ route('order.pay', $order) }}" class="bg-brand text-white text-sm px-4 py-2 rounded-full">Pay with GCash</a>
                <form method="POST" action="{{ route('order.pay.cod', $order) }}">@csrf<button class="border border-brand text-brand text-sm px-4 py-2 rounded-full">Pay on pickup instead</button></form>
            </div>
        </div>
    @elseif($order->payment_status === 'verifying')
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 mt-6 text-sm">
            <p class="font-bold">We are verifying your GCash payment</p>
            <p class="text-xs text-black/60">Reference no. {{ $order->payment_ref }}. This usually takes a few minutes. Your receipt was emailed to {{ $order->email }}.</p>
        </div>
    @endif

    <div class="grid lg:grid-cols-5 gap-6 mt-6">
        {{-- Left --}}
        <div class="lg:col-span-3 space-y-5">
            <div class="bg-white rounded-2xl p-5">
                <div class="flex justify-between">
                    <h2 class="font-bold">{{ $order->type === 'Pickup' ? 'Kitchen Self-Pickup' : 'Local Delivery' }}</h2>
                    <span class="text-xs text-brand">{{ $order->status_label }}</span>
                </div>
                <div class="bg-band rounded-xl p-4 mt-3">
                    <div class="flex flex-wrap justify-between gap-2">
                        <p class="text-lg font-extrabold text-brand">{{ $order->created_at->format('M d · g:i A') }}</p>
                        <span class="bg-brand text-white text-[10px] px-3 py-1 rounded-full">{{ $order->status === 0 ? 'ORDER RECEIVED' : strtoupper($order->status_label) }}</span>
                    </div>
                    @php $pct = [25, 50, 75, 100][$order->status] ?? 25; @endphp
                    <div class="h-2 bg-white rounded-full mt-3 overflow-hidden"><div class="h-2 bg-brand" style="width: {{ $pct }}%"></div></div>
                    <div class="flex justify-between text-[10px] mt-2 text-black/60">
                        <span>1. Placed</span><span>2. Kitchen Cooking</span><span>3. Packed &amp; Ready</span><span>4. Handed Over</span>
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-3 mt-4 text-xs">
                    <div class="bg-cream rounded-xl p-3">
                        <p class="font-bold text-brand">{{ $order->type === 'Pickup' ? 'Pickup Location' : 'Delivery Address' }}</p>
                        <p class="mt-1 text-black/60">{{ $order->type === 'Pickup' ? "Lola's Tapsilogan Poblacion Kitchen, Poblacion, Tayug, Pangasinan" : $order->address }}</p>
                    </div>
                    <div class="bg-cream rounded-xl p-3">
                        <p class="font-bold text-brand">Your details</p>
                        <p class="mt-1 text-black/60">{{ $order->customer }} · {{ $order->phone }}</p>
                    </div>
                </div>
            </div>

            @if($order->notes)
                <div class="bg-white rounded-2xl p-5">
                    <h2 class="font-bold">Kitchen Notes &amp; Preferences</h2>
                    <p class="bg-band rounded-xl p-3 mt-3 text-sm italic">"{{ $order->notes }}"</p>
                </div>
            @endif

            <div class="bg-band rounded-2xl p-5 flex items-center gap-4">
                <div class="w-10 h-10 rounded-full bg-brand text-white flex items-center justify-center">☎</div>
                <div class="flex-1"><p class="font-bold">Need to modify your order?</p><p class="text-xs text-black/60">Call the kitchen within 5 minutes of ordering.</p></div>
                <p class="font-bold text-sm">+63 917 000 0000</p>
            </div>
        </div>

        {{-- Receipt --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl p-5">
                <div class="text-center">
                    <p class="font-extrabold text-lg">Lola's Tapsilogan</p>
                    <p class="text-[10px] text-black/50">Poblacion, Tayug, Pangasinan</p>
                </div>
                <hr class="my-4 border-line border-dashed">
                <p class="text-[10px] tracking-widest text-black/50">ORDER DETAILS</p>
                @foreach($order->items as $item)
                    <div class="flex justify-between gap-3 text-sm mt-3">
                        <div><p class="font-bold">{{ $item->qty }} × {{ $item->name }}</p></div>
                        <p class="font-bold whitespace-nowrap">₱{{ number_format($item->price * $item->qty, 2) }}</p>
                    </div>
                @endforeach
                <hr class="my-4 border-line border-dashed">
                <div class="text-xs space-y-1">
                    <div class="flex justify-between"><span class="text-black/60">Subtotal</span><span>₱{{ number_format($order->subtotal, 2) }}</span></div>
                    @if($order->discount > 0)
                        <div class="flex justify-between text-green-700"><span>Promo applied</span><span>-₱{{ number_format($order->discount, 2) }}</span></div>
                    @endif
                    <div class="flex justify-between"><span class="text-black/60">{{ $order->type === 'Delivery' ? 'Delivery fee' : 'Pickup handling fee' }}</span><span>{{ $order->fee > 0 ? '₱' . number_format($order->fee, 2) : 'FREE' }}</span></div>
                </div>
                <hr class="my-4 border-line border-dashed">
                <div class="flex justify-between items-end">
                    <span class="font-bold">Total</span>
                    <span class="text-3xl font-extrabold text-brand">₱{{ number_format($order->total, 2) }}</span>
                </div>
            </div>
            <a href="{{ route('order.track', $order) }}" class="block text-center mt-4 bg-brand text-white rounded-full py-3 text-sm font-semibold">Track My Order Status Live</a>
            <a href="{{ route('menu') }}" class="block text-center mt-3 text-sm text-brown underline">Back to Menu</a>
        </div>
    </div>
</section>
@endsection
