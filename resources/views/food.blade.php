@extends('layouts.app')

@section('title', $dish->name . " · Lola's Tapsilogan")

@section('content')
@php
    $custom = in_array($dish->category, ['Silog', 'Sizzling']);
    $opts = config('lolas.options');
    $groups = [
        ['egg', '1. Egg Style & Doneness', 'radio', true],
        ['rice', '2. Rice Preference', 'radio', true],
        ['sauces', '3. Dipping Sauce & Condiments', 'checkbox', false],
        ['extras', '4. Extra Add-ons & Sizzling Sides', 'checkbox', false],
    ];
@endphp
<section class="max-w-6xl mx-auto px-5 py-8">
    <p class="text-xs text-black/50">
        <a href="{{ route('home') }}">Home</a> › <a href="{{ route('menu') }}">Menu</a> › {{ $dish->category }} › {{ $dish->name }}
    </p>

    <div class="grid lg:grid-cols-5 gap-6 mt-4">
        {{-- Left: photo and info --}}
        <div class="lg:col-span-3 space-y-4">
            <div class="bg-white rounded-2xl p-3">
                <div class="relative h-80 rounded-xl bg-[#F5D5C8] flex items-center justify-center text-7xl overflow-hidden">
                    @if($dish->image_url)<img src="{{ $dish->image_url }}" alt="{{ $dish->name }}" class="absolute inset-0 w-full h-full object-cover">@else 🍽 @endif
                    <span class="absolute left-3 top-3 bg-brown text-white text-[10px] px-3 py-1 rounded-full">Heritage Recipe · Since 1985</span>
                    <span class="absolute left-3 bottom-3 bg-white text-xs px-3 py-1 rounded-full">★ 4.9 (240 reviews)</span>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-3 text-xs">
                    @foreach([['Cooking', '10–15 min'], ['Delivery', 'Free in Tayug'], ['Portion', '1 person'], ['Allergens', 'Egg, soy']] as [$l, $v])
                        <div class="bg-cream rounded-xl p-3"><p class="text-[10px] text-black/50">{{ $l }}</p><p class="font-bold">{{ $v }}</p></div>
                    @endforeach
                </div>
            </div>
            <div class="bg-band border-l-4 border-brand p-4 text-sm">
                <p class="font-bold text-brand">Lola's Cast Iron Promise</p>
                <p class="text-black/60 mt-1">Cooked fresh on cast iron to order and delivered hot within 20–30 minutes in Tayug. Packed in insulated boxes to keep the sizzle.</p>
            </div>
        </div>

        {{-- Right: options --}}
        <form method="POST" action="{{ route('cart.store', $dish) }}" id="foodForm" data-base="{{ $dish->price }}"
              class="lg:col-span-2 bg-white rounded-2xl p-5">
            @csrf
            <div class="flex justify-between gap-3">
                <div>
                    <span class="bg-[#FCE3B5] text-[#8A6A12] text-[10px] font-bold px-2 py-1 rounded-full">BESTSELLER</span>
                    <h1 class="text-2xl font-extrabold mt-2">{{ $dish->name }}</h1>
                </div>
                <p class="text-2xl font-extrabold text-brand">₱{{ number_format($dish->price, 2) }}</p>
            </div>
            <p class="text-sm text-black/60 mt-3">{{ $dish->description }}. Cooked to order with Lola's family recipe.</p>
            <hr class="my-5 border-line">

            @if($custom)
                @foreach($groups as [$field, $title, $type, $required])
                    <div class="mb-5">
                        <div class="flex justify-between">
                            <h3 class="font-bold text-sm">{{ $title }}</h3>
                            <span class="text-[10px] text-brand">{{ $required ? 'REQUIRED' : 'Optional' }}</span>
                        </div>
                        @foreach($opts[$field] as $label => $price)
                            <label class="flex items-center gap-3 border border-line rounded-xl px-3 py-2 mt-2 cursor-pointer text-sm hover:bg-cream">
                                <input type="{{ $type }}" name="{{ $field }}{{ $type === 'checkbox' ? '[]' : '' }}"
                                       value="{{ $label }}" data-price="{{ $price }}"
                                       @checked($type === 'radio' && $loop->first) class="accent-[#B5321F]">
                                <span class="flex-1">{{ $label }}</span>
                                <span class="text-xs {{ $price ? 'text-brand' : 'text-black/40' }}">{{ $price ? '+₱' . $price : 'Free' }}</span>
                            </label>
                        @endforeach
                    </div>
                @endforeach
            @endif

            <h3 class="font-bold text-sm">{{ $custom ? '5. ' : '' }}Special Kitchen Instructions</h3>
            <textarea name="instructions" rows="3" maxlength="300" placeholder="e.g. less oil, extra egg, no onions…"
                      class="mt-2 w-full rounded-xl bg-cream px-3 py-2 text-sm"></textarea>
            <hr class="my-5 border-line">

            <div class="flex items-center justify-between">
                <p id="price" class="text-3xl font-extrabold text-brand">₱0</p>
                <div class="flex items-center border border-line rounded-full">
                    <button type="button" onclick="step(-1)" class="px-3 py-1 text-lg">−</button>
                    <input name="qty" type="number" min="1" max="50" value="1" class="w-10 text-center bg-transparent font-bold">
                    <button type="button" onclick="step(1)" class="px-3 py-1 text-lg">+</button>
                </div>
            </div>
            <div class="grid grid-cols-5 gap-2 mt-4">
                <button class="col-span-3 bg-brand text-white rounded-full py-3 text-sm font-semibold">Add to Tray</button>
                <button name="buy_now" value="1" class="col-span-2 border border-line rounded-full py-3 text-sm font-semibold">Buy Now</button>
            </div>
            @if($errors->any())
                <p class="text-xs text-brand mt-3">{{ $errors->first() }}</p>
            @endif
        </form>
    </div>

    <h2 class="text-2xl font-bold mt-12">Frequently Paired With This {{ $dish->name }}</h2>
    <div class="grid sm:grid-cols-3 gap-4 mt-4">
        @foreach($pairs as $p)
            <div class="bg-white rounded-xl p-3 flex items-center gap-3">
                <a href="{{ route('food', $p) }}" class="w-16 h-16 rounded-lg bg-[#F5D5C8] flex items-center justify-center text-2xl">🍽</a>
                <div class="flex-1">
                    <p class="text-[10px] text-brand">{{ strtoupper($p->category) }}</p>
                    <a href="{{ route('food', $p) }}" class="font-bold text-sm">{{ $p->name }}</a>
                    <p class="text-brand font-bold text-sm">₱{{ number_format($p->price) }}</p>
                </div>
                <form method="POST" action="{{ route('cart.add', $p) }}">@csrf
                    <button class="text-brand text-2xl leading-none" title="Add">＋</button>
                </form>
            </div>
        @endforeach
    </div>
</section>

<script>
    const f = document.getElementById('foodForm');
    function calc() {
        let unit = parseFloat(f.dataset.base);
        f.querySelectorAll('input[data-price]:checked').forEach(i => unit += parseFloat(i.dataset.price));
        const qty = Math.max(1, parseInt(f.qty.value) || 1);
        document.getElementById('price').textContent = '₱' + (unit * qty).toLocaleString();
    }
    function step(n) { f.qty.value = Math.max(1, (parseInt(f.qty.value) || 1) + n); calc(); }
    f.addEventListener('change', calc);
    f.addEventListener('input', calc);
    calc();
</script>
@endsection
