@extends('layouts.app')

@section('title', "Order {$order->reference} · Lola's Tapsilogan")

@push('head')
    @if($order->status < 3)<meta http-equiv="refresh" content="20">@endif
@endpush

@section('content')
@php
    $steps = [
        ['Order Received', 'Confirmed by the kitchen'],
        ['Sizzling in Kitchen', 'Your food is on the cast iron'],
        ['Packed & Ready', $order->type === 'Pickup' ? 'Waiting at the counter' : 'Ready for the rider'],
        [$order->type === 'Pickup' ? 'Order Handed Over' : 'Delivered', 'Enjoy your meal!'],
    ];
    $chef = [
        0 => 'Salamat po! We have your order and Lola is reading the ticket.',
        1 => 'Kupoy is searing your order on the seasoned cast iron for extra flavor.',
        2 => 'All packed and still hot. Come and get it!',
        3 => 'Enjoy your meal! Thank you for choosing Lola\'s.',
    ][$order->status];
@endphp
<section class="max-w-6xl mx-auto px-5 py-8">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-3xl font-extrabold">Live Order Tracker</h1>
            <p class="text-sm text-black/60">Real-time updates directly from Lola's kitchen in Tayug, Pangasinan. This page refreshes by itself.</p>
        </div>
        <div class="bg-band rounded-xl px-4 py-2 text-xs"><span class="text-green-600">●</span> Kitchen is open · 6 AM – 10 PM</div>
    </div>

    {{-- Tracker --}}
    <div class="bg-white rounded-2xl p-6 mt-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex gap-2 items-center">
                <span class="bg-band text-brand text-xs px-3 py-1 rounded-full">Order {{ $order->reference }}</span>
                <span class="bg-brand text-white text-xs px-3 py-1 rounded-full">{{ $order->status === 3 ? 'Order complete' : 'Kitchen: ' . $steps[$order->status][0] }}</span>
            </div>
            <div class="text-right text-xs">
                <p class="text-black/50">Estimated ready by</p>
                <p class="text-lg font-extrabold text-brand">{{ $order->created_at->addMinutes(25)->format('g:i A') }}</p>
            </div>
        </div>
        <hr class="my-5 border-line">
        <div class="grid grid-cols-4 gap-2">
            @foreach($steps as $i => $s)
                <div>
                    <div class="flex items-center">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm {{ $i <= $order->status ? 'bg-brand text-white' : 'bg-band text-black/30' }}">{{ $i < $order->status ? '✓' : ($i + 1) }}</div>
                        @if($i < 3)<div class="flex-1 h-0.5 {{ $i < $order->status ? 'bg-brand' : 'bg-line' }}"></div>@endif
                    </div>
                    <p class="font-bold text-xs md:text-sm mt-2 {{ $i <= $order->status ? '' : 'text-black/30' }}">{{ $s[0] }}</p>
                    <p class="text-[10px] text-black/40 hidden md:block">{{ $s[1] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid lg:grid-cols-5 gap-6 mt-6">
        <div class="lg:col-span-3 space-y-4">
            <div class="bg-band rounded-2xl p-4 flex gap-3">
                <div class="w-10 h-10 rounded-full bg-[#8A4B3C] text-white flex items-center justify-center">🍴</div>
                <div><p class="text-xs text-brand font-bold">Chef Bartolome says…</p><p class="text-sm italic mt-1">"{{ $chef }}"</p></div>
            </div>
            <div class="bg-band rounded-2xl p-4 text-sm">
                <p class="font-bold">{{ $order->type === 'Pickup' ? 'Self-pickup at Tayug Poblacion Kitchen' : 'Delivery address' }}</p>
                <p class="text-xs text-black/60 mt-1">{{ $order->type === 'Pickup' ? 'Show order ' . $order->reference . ' at Window 1.' : $order->address }}</p>
            </div>
            <a href="{{ route('menu') }}" class="block text-center border border-brand text-brand rounded-full py-2 text-sm w-48">Order Again</a>
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl p-5">
            <div class="flex justify-between"><h2 class="font-bold">Order Summary</h2><span class="bg-band text-brand text-[10px] px-3 py-1 rounded-full">{{ $order->payment }}</span></div>
            <hr class="my-3 border-line">
            @foreach($order->items as $it)
                <div class="flex justify-between gap-3 text-sm mb-2"><span>{{ $it->qty }} × {{ $it->name }}</span><b>₱{{ number_format($it->price * $it->qty, 2) }}</b></div>
            @endforeach
            <hr class="my-3 border-line">
            <div class="text-xs space-y-1">
                <div class="flex justify-between"><span class="text-black/60">Items</span><span>₱{{ number_format($order->subtotal, 2) }}</span></div>
                @if($order->discount > 0)<div class="flex justify-between text-green-700"><span>Promo</span><span>-₱{{ number_format($order->discount, 2) }}</span></div>@endif
                <div class="flex justify-between"><span class="text-black/60">Fee</span><span>{{ $order->fee > 0 ? '₱' . number_format($order->fee, 2) : 'FREE' }}</span></div>
            </div>
            <div class="flex justify-between items-end mt-3"><b class="text-brand">Total</b><span class="text-2xl font-extrabold text-brand">₱{{ number_format($order->total, 2) }}</span></div>
        </div>
    </div>

    {{-- Past orders + catering --}}
    <div class="grid md:grid-cols-2 gap-6 mt-10">
        <div>
            <h3 class="font-bold text-lg">Past Completed Orders</h3>
            @forelse($past as $p)
                <div class="bg-white rounded-xl p-3 mt-3 flex justify-between text-sm">
                    <div><p class="text-[10px] text-black/50">{{ $p->reference }} · {{ $p->created_at->format('M d') }}</p><p class="font-semibold">{{ $p->items->pluck('name')->take(2)->implode(', ') ?: 'Order' }}</p></div>
                    <b class="text-brand">₱{{ number_format($p->total) }}</b>
                </div>
            @empty
                <p class="text-sm text-black/50 mt-3">No completed orders yet.</p>
            @endforelse
        </div>
        <div>
            <h3 class="font-bold text-lg">Catering Inquiries</h3>
            @forelse($inquiries as $c)
                <div class="bg-band rounded-xl p-3 mt-3 text-sm">
                    <span class="bg-white text-brand text-[10px] px-2 py-0.5 rounded-full">{{ \App\Models\CateringRequest::STATUSES[$c->status] }}</span>
                    <p class="font-semibold mt-1">{{ $c->event_type }} · {{ $c->pax }} guests</p>
                    <p class="text-xs text-black/60">{{ $c->event_date->format('M d, Y') }} · ₱{{ number_format($c->total) }}</p>
                </div>
            @empty
                <p class="text-sm text-black/50 mt-3">No catering requests yet. <a href="{{ route('catering.request') }}" class="text-brand underline">Plan an event</a></p>
            @endforelse
        </div>
    </div>
</section>
@endsection
