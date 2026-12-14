@extends('layouts.app')

@section('title', "Menu · Lola's Tapsilogan")

@section('content')
<section class="max-w-6xl mx-auto px-5 py-10">
    <span class="bg-band text-brand text-xs font-semibold rounded-full px-3 py-1">FULL MENU · TAYUG, PANGASINAN</span>
    <h1 class="text-3xl md:text-4xl font-extrabold mt-3">Lola's Full Menu &amp; Bilao Trays</h1>
    <p class="text-black/60 mt-2 max-w-2xl">Browse every silog plate, sizzling favorite, ulam and party tray. Add what you like, then check out online.</p>

    {{-- Filters (plain GET form, no JavaScript needed) --}}
    <form method="GET" action="{{ route('menu') }}" class="mt-6 flex flex-wrap items-center gap-3">
        <input type="hidden" name="category" value="{{ request('category') }}">
        <input name="q" value="{{ request('q') }}" placeholder="Search dishes…"
               class="rounded-xl border border-line bg-white px-4 py-2 text-sm w-60">
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="spicy" value="1" @checked(request()->boolean('spicy')) class="accent-[#B5321F]"> Spicy only
        </label>
        <select name="sort" class="rounded-xl border border-line bg-white px-3 py-2 text-sm">
            <option value="">Popular</option>
            <option value="low" @selected(request('sort') === 'low')>Price: Low to High</option>
            <option value="high" @selected(request('sort') === 'high')>Price: High to Low</option>
        </select>
        <button class="bg-brown text-white text-sm px-4 py-2 rounded-xl">Apply</button>
    </form>

    <div class="flex flex-wrap gap-2 mt-4">
        @foreach($categories as $cat)
            @php $active = (request('category') ?: 'All Menu') === $cat; @endphp
            <a href="{{ request()->fullUrlWithQuery(['category' => $cat]) }}"
               class="text-xs px-4 py-2 rounded-full {{ $active ? 'bg-brown text-white' : 'bg-white' }}">{{ $cat }}</a>
        @endforeach
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-6">
        @forelse($dishes as $dish)
            @include('partials.dish-card', ['dish' => $dish])
        @empty
            <p class="col-span-full text-center text-black/50 py-12">No dishes found.</p>
        @endforelse
    </div>

    <div class="bg-band rounded-2xl p-6 mt-10 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h3 class="text-xl font-bold">Planning a Gathering in Tayug or nearby Pangasinan Towns?</h3>
            <p class="text-sm text-black/60 mt-1">Order bilao trays and party packs ahead. Lola will prepare everything fresh.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ request()->fullUrlWithQuery(['category' => 'Bilao Trays']) }}" class="bg-brand text-white text-sm px-4 py-2 rounded-full">Browse Bilao Trays</a>
            <a href="{{ url('/order') }}" class="border border-brand text-brand text-sm px-4 py-2 rounded-full">Go to Checkout</a>
        </div>
    </div>
</section>
@endsection
