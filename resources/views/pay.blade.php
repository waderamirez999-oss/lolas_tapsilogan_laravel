@extends('layouts.app')

@section('title', "Pay with GCash · Lola's Tapsilogan")

@section('content')
<section class="max-w-4xl mx-auto px-5 py-10">
    <p class="text-xs text-black/50">Order {{ $order->reference }}</p>
    <h1 class="text-3xl font-extrabold mt-1">Pay with GCash</h1>
    <p class="text-black/60 text-sm mt-1">Scan Lola's QR code, pay the exact amount, then send us the reference number.</p>

    <div class="grid md:grid-cols-2 gap-6 mt-6">
        {{-- QR --}}
        <div class="bg-white rounded-2xl p-6 text-center">
            <p class="text-xs tracking-widest text-black/50">AMOUNT TO PAY</p>
            <p class="text-4xl font-extrabold text-brand mt-1">₱{{ number_format($order->total, 2) }}</p>
            <p class="text-xs text-black/50 mt-1">Please enter this exact amount in GCash.</p>

            @if($qrUrl)
                <img src="{{ $qrUrl }}" alt="GCash QR code" class="mx-auto mt-5 w-64 max-w-full rounded-xl border border-line">
            @else
                <div class="mx-auto mt-5 w-64 h-64 rounded-xl bg-band flex items-center justify-center text-sm text-black/50 p-4">
                    The GCash QR code has not been set up yet. Please choose "Pay on pickup" below or call the kitchen.
                </div>
            @endif
            @if($gcashName || $gcashNumber)
                <p class="mt-4 font-bold">{{ $gcashName }}</p>
                <p class="text-sm text-black/60">{{ $gcashNumber }}</p>
            @endif
        </div>

        {{-- Steps + form --}}
        <div class="space-y-4">
            <div class="bg-white rounded-2xl p-5 text-sm">
                <p class="font-bold">How to pay</p>
                <ol class="list-decimal ml-5 mt-2 space-y-1 text-black/70">
                    <li>Open the <b>GCash</b> app and tap <b>Scan QR</b>.</li>
                    <li>Scan the QR code and enter <b>₱{{ number_format($order->total, 2) }}</b>.</li>
                    <li>After paying, copy the <b>Ref No.</b> from your GCash receipt.</li>
                    <li>Type it below. A screenshot helps us verify faster.</li>
                </ol>
            </div>

            <form method="POST" action="{{ route('order.pay.submit', $order) }}" enctype="multipart/form-data" class="bg-white rounded-2xl p-5 space-y-3">
                @csrf
                <div>
                    <label class="text-xs text-black/60">GCash reference number *</label>
                    <input name="reference" value="{{ old('reference') }}" inputmode="numeric" placeholder="e.g. 1234 567 890123"
                           class="w-full rounded-xl bg-cream px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="text-xs text-black/60">Screenshot of your payment (optional)</label>
                    <input type="file" name="proof" accept="image/*" class="w-full text-xs">
                </div>
                @if($errors->any())<p class="text-xs text-brand">{{ $errors->first() }}</p>@endif
                <button class="w-full bg-brand text-white rounded-full py-3 font-semibold">I have paid, send my receipt</button>
                <p class="text-[11px] text-black/50">Your receipt will be emailed to <b>{{ $order->email }}</b>.</p>
            </form>

            <form method="POST" action="{{ route('order.pay.cod', $order) }}">
                @csrf
                <button class="w-full border border-brand text-brand rounded-full py-2 text-sm">Pay on pickup / delivery instead</button>
            </form>
        </div>
    </div>
</section>
@endsection
