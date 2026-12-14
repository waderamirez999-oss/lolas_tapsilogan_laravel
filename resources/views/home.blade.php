@extends('layouts.app')

@section('content')
{{-- Strip --}}
<div class="bg-band px-5 py-2 flex items-center gap-3 text-xs">
    <span class="bg-brand text-white font-bold rounded-full px-3 py-1">OPEN NOW</span>
    <span>Fresh silog, sizzling favorites &amp; party trays – daily</span>
</div>

{{-- Hero --}}
<section class="max-w-6xl mx-auto px-5 py-12 grid md:grid-cols-2 gap-10 items-center">
    <div>
        <span class="bg-band text-brand text-xs font-semibold rounded-full px-3 py-1">Filipino comfort food in Tayug</span>
        <h1 class="text-4xl md:text-5xl font-extrabold text-brand leading-tight mt-4">Home-style Filipino favorites, made for every occasion.</h1>
        <p class="text-black/60 mt-4">Hearty silog plates, sizzling classics and party trays, cooked the way Lola always has, with family recipes and generous servings.</p>
        <div class="flex flex-wrap gap-3 mt-6">
            <a href="{{ route('menu') }}" class="bg-brand text-white px-6 py-3 rounded-full">Order Daily Silog</a>
            <a href="{{ url('/catering') }}" class="border border-brand text-brand px-6 py-3 rounded-full">Party Meals &amp; Trays</a>
        </div>
        <div class="flex gap-8 mt-8 text-sm">
            <div><p class="font-bold text-lg">20 Yrs</p><p class="text-xs text-black/50">Serving Tayug</p></div>
            <div><p class="font-bold text-lg">60+</p><p class="text-xs text-black/50">Home-cooked dishes</p></div>
            <div><p class="font-bold text-lg">5.0 ★</p><p class="text-xs text-black/50">Local reviews</p></div>
        </div>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div class="h-64 rounded-2xl bg-[#F5D5C8] flex items-center justify-center text-5xl">🍳</div>
        <div class="h-64 rounded-2xl bg-[#F5D5C8] flex items-center justify-center text-5xl mt-10">🥘</div>
    </div>
</section>

{{-- Why --}}
<section class="bg-band py-12">
    <div class="max-w-6xl mx-auto px-5">
        <p class="text-center text-xs tracking-widest text-brand">WHY LOCALS CHOOSE US</p>
        <h2 class="text-center text-3xl font-bold mt-1">Why Pangasinan Loves Lola's</h2>
        <div class="grid md:grid-cols-3 gap-5 mt-8">
            @foreach([
                ['🍲', 'Home-cooked, all-day plates', "Silog meals and ulam made fresh every morning from Lola's recipes."],
                ['🎉', 'Tray meals for events', 'Party trays and catering sized for birthdays, fiestas and reunions.'],
                ['🛵', 'Fast pickup & delivery', 'Order online and get it hot at your door or ready to collect.'],
            ] as [$icon, $title, $text])
                <div class="bg-white rounded-2xl p-5">
                    <div class="w-11 h-11 rounded-xl bg-band flex items-center justify-center text-xl">{{ $icon }}</div>
                    <h3 class="font-bold mt-3">{{ $title }}</h3>
                    <p class="text-sm text-black/60 mt-1">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Favorites (from the database) --}}
<section class="max-w-6xl mx-auto px-5 py-12">
    <p class="text-xs tracking-widest text-brand">DAILY FAVORITES</p>
    <h2 class="text-3xl font-bold mt-1">Tayug's Favorite Silog</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
        @foreach($favorites as $dish)
            @include('partials.dish-card', ['dish' => $dish])
        @endforeach
    </div>
    <div class="text-center mt-6">
        <a href="{{ route('menu') }}" class="text-brand text-sm underline">See full menu →</a>
    </div>
</section>
@endsection
