@extends('layouts.app')

@section('title', "Checkout · Lola's Tapsilogan")

@section('content')
<section class="max-w-6xl mx-auto px-5 py-8">
    <p class="text-xs text-black/50">Home › Menu › <span class="text-brand font-semibold">Secure Checkout</span></p>
    <h1 class="text-3xl md:text-4xl font-extrabold mt-3">Review &amp; Place Your Order</h1>
    <p class="text-black/60 mt-1">Authentic Pangasinan breakfast &amp; sizzling favorites, prepared fresh in Poblacion, Tayug.</p>

    @if($errors->any())
        <div class="bg-band text-brand text-sm rounded-xl p-3 mt-4">
            <p class="font-bold">Please fix the following:</p>
            <ul class="list-disc ml-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="grid lg:grid-cols-5 gap-6 mt-6">
        {{-- Left: checkout form --}}
        <form id="checkout" method="POST" action="{{ route('order.store') }}" class="lg:col-span-3 space-y-5">
            @csrf

            {{-- 1. Fulfillment --}}
            <div class="bg-white rounded-2xl p-5">
                <h2 class="font-bold text-lg">1. Fulfillment Method</h2>
                <div class="grid grid-cols-2 gap-2 mt-3 bg-band p-1 rounded-xl text-sm text-center">
                    @foreach(['Pickup' => 'Pick Up at Tayug Kitchen', 'Delivery' => 'Local Delivery (Pangasinan)'] as $val => $label)
                        <label class="cursor-pointer">
                            <input type="radio" name="type" value="{{ $val }}" class="peer hidden" @checked(old('type', 'Pickup') === $val)>
                            <span class="block py-3 rounded-lg font-semibold text-black/60 peer-checked:bg-white peer-checked:text-brand">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                <div id="pickupBox" class="bg-band rounded-xl p-4 mt-4 text-sm">
                    <p class="font-bold">Tayug Main Kitchen</p>
                    <p class="text-xs text-black/60">Poblacion, Tayug, Pangasinan · Open daily, 6 AM – 10 PM</p>
                </div>
                <div id="addressBox" class="mt-4 hidden">
                    <label class="text-xs text-black/60">Delivery address</label>
                    <textarea name="address" rows="2" placeholder="House no., street, barangay, town"
                              class="w-full rounded-xl border border-line px-3 py-2 text-sm">{{ old('address') }}</textarea>
                </div>
            </div>

            {{-- 2. Contact --}}
            <div class="bg-white rounded-2xl p-5">
                <h2 class="font-bold text-lg">2. Customer Contact Info</h2>
                <div class="grid sm:grid-cols-2 gap-3 mt-3 text-sm">
                    <div class="sm:col-span-2">
                        <label class="text-xs text-black/60">Full name *</label>
                        <input name="customer" value="{{ old('customer') }}" class="w-full rounded-xl border border-line px-3 py-2" placeholder="Maria Clara Santos">
                    </div>
                    <div>
                        <label class="text-xs text-black/60">Mobile number *</label>
                        <input name="phone" value="{{ old('phone') }}" class="w-full rounded-xl border border-line px-3 py-2" placeholder="0917 555 1234">
                    </div>
                    <div>
                        <label class="text-xs text-black/60">Gmail / email for your receipt *</label>
                        <input name="email" type="email" value="{{ old('email') }}" class="w-full rounded-xl border border-line px-3 py-2" placeholder="yourname@gmail.com">
                    </div>
                </div>
            </div>

            {{-- 3. Notes --}}
            <div class="bg-white rounded-2xl p-5">
                <h2 class="font-bold text-lg">3. Kitchen Notes</h2>
                <textarea name="notes" rows="3" placeholder="Allergies, less oil, extra egg…"
                          class="mt-3 w-full rounded-xl border border-line px-3 py-2 text-sm">{{ old('notes') }}</textarea>
            </div>

            {{-- 4. Payment --}}
            <div class="bg-white rounded-2xl p-5">
                <h2 class="font-bold text-lg">4. Payment Method</h2>
                <p class="text-xs text-black/50 mt-1">GCash: you will see Lola's QR code on the next page. Your receipt is emailed to you.</p>
                @foreach($payments as $p)
                    <label class="flex items-center gap-3 border border-line rounded-xl px-4 py-3 mt-2 cursor-pointer text-sm has-[:checked]:border-brand has-[:checked]:bg-cream">
                        <input type="radio" name="payment" value="{{ $p }}" class="accent-[#B5321F]" @checked(old('payment', $payments[0]) === $p)>
                        <span class="font-semibold">{{ $p }}</span>
                    </label>
                @endforeach
            </div>
        </form>

        {{-- Right: summary --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl p-5 shadow-sm lg:sticky lg:top-20"
                 id="summary" data-subtotal="{{ $subtotal }}" data-discount="{{ $discount }}" data-fee="{{ $fee }}">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="font-bold text-lg">Order Summary</h2>
                        <p class="text-xs text-black/50">Freshly prepared to order</p>
                    </div>
                    <form method="POST" action="{{ route('cart.clear') }}">@csrf @method('DELETE')
                        <button class="bg-band text-brand text-xs px-3 py-1 rounded-full">Clear Tray</button>
                    </form>
                </div>
                <hr class="my-4 border-line">

                @foreach($lines as $l)
                    <div class="flex gap-3 mb-4">
                        <div class="w-14 h-14 rounded-lg bg-[#F5D5C8] flex items-center justify-center">🍽</div>
                        <div class="flex-1 text-sm">
                            <div class="flex justify-between gap-2">
                                <p class="font-bold">{{ $l['name'] }}</p>
                                <form method="POST" action="{{ route('cart.remove', $l['key']) }}">@csrf @method('DELETE')
                                    <button class="text-black/40 hover:text-brand" title="Remove">✕</button>
                                </form>
                            </div>
                            @foreach($l['options'] as $o)<p class="text-[10px] text-black/50">• {{ $o }}</p>@endforeach
                            <div class="flex justify-between items-center mt-2">
                                <div class="flex items-center bg-band rounded-full text-sm">
                                    <form method="POST" action="{{ route('cart.update', $l['key']) }}">@csrf @method('PATCH')
                                        <input type="hidden" name="qty" value="{{ $l['qty'] - 1 }}">
                                        <button class="px-3 py-1">−</button>
                                    </form>
                                    <span class="px-1 font-semibold">{{ $l['qty'] }}</span>
                                    <form method="POST" action="{{ route('cart.update', $l['key']) }}">@csrf @method('PATCH')
                                        <input type="hidden" name="qty" value="{{ $l['qty'] + 1 }}">
                                        <button class="px-3 py-1">+</button>
                                    </form>
                                </div>
                                <p class="font-bold text-brand">₱{{ number_format($l['total'], 2) }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach

                <hr class="my-4 border-line">
                <form method="POST" action="{{ route('cart.promo') }}" class="flex gap-2">
                    @csrf
                    <input name="code" value="{{ session('promo') }}" placeholder="Promo code (try TAYUGFIRST)"
                           class="flex-1 rounded-xl bg-band px-3 py-2 text-sm uppercase">
                    <button class="bg-band text-brand text-sm px-4 rounded-xl">{{ session('promo') ? 'Applied' : 'Apply' }}</button>
                </form>
                @if(session('promo_error'))<p class="text-xs text-brand mt-1">{{ session('promo_error') }}</p>@endif
                @if($discount > 0)<p class="text-xs text-green-700 mt-1">Promo "{{ session('promo') }}" applied: ₱{{ number_format($discount) }} off</p>@endif

                <div class="text-sm mt-4 space-y-1">
                    <div class="flex justify-between"><span class="text-black/60">Items subtotal</span><span>₱{{ number_format($subtotal, 2) }}</span></div>
                    @if($discount > 0)
                        <div class="flex justify-between text-green-700"><span>Voucher discount</span><span>-₱{{ number_format($discount, 2) }}</span></div>
                    @endif
                    <div class="flex justify-between"><span class="text-black/60" id="feeLabel">Pickup handling fee</span><span id="feeValue">FREE</span></div>
                </div>
                <hr class="my-4 border-line">
                <div class="flex justify-between items-end">
                    <span class="font-bold">Total Amount</span>
                    <span id="total" class="text-3xl font-extrabold text-brand">₱0.00</span>
                </div>
                <p class="text-[10px] text-black/40">VAT inclusive, no hidden fees</p>

                <button form="checkout" class="w-full mt-4 bg-brand text-white rounded-full py-3 font-semibold hover:opacity-90">
                    Place Order
                </button>
                <a href="{{ route('menu') }}" class="block text-center text-xs mt-3 text-brown">← Continue Browsing Menu</a>
            </div>
        </div>
    </div>
</section>

<script>
    const sum = document.getElementById('summary');
    const base = parseFloat(sum.dataset.subtotal) - parseFloat(sum.dataset.discount);
    const fee = parseFloat(sum.dataset.fee);
    function refresh() {
        const delivery = document.querySelector('input[name=type]:checked').value === 'Delivery';
        document.getElementById('addressBox').classList.toggle('hidden', !delivery);
        document.getElementById('pickupBox').classList.toggle('hidden', delivery);
        document.getElementById('feeLabel').textContent = delivery ? 'Delivery fee' : 'Pickup handling fee';
        document.getElementById('feeValue').textContent = delivery ? '₱' + fee.toFixed(2) : 'FREE';
        document.getElementById('total').textContent = '₱' + (base + (delivery ? fee : 0)).toLocaleString(undefined, {minimumFractionDigits: 2});
    }
    document.querySelectorAll('input[name=type]').forEach(r => r.addEventListener('change', refresh));
    refresh();
</script>
@endsection
