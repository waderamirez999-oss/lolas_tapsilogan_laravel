@extends('layouts.app')

@section('title', "Packages · Lola's Tapsilogan")

@section('content')
<section class="max-w-6xl mx-auto px-5 py-12 grid md:grid-cols-2 gap-10 items-center">
    <div>
        <p class="text-xs tracking-widest text-brand">CATERING PACKAGES</p>
        <h1 class="text-4xl md:text-5xl font-extrabold text-brand leading-tight mt-2">Handaan packages, Lola-style.</h1>
        <p class="text-black/60 mt-4">Simple, generous packages for every celebration, with fair prices and food made the way family makes it.</p>
        <div class="flex gap-3 mt-6">
            <a href="#packages" class="bg-brand text-white px-6 py-3 rounded-full">Browse Packages</a>
            <a href="{{ route('catering.request') }}" class="border border-brand text-brand px-6 py-3 rounded-full">Get a Quote</a>
        </div>
        <div class="flex gap-5 mt-5 text-xs text-black/60"><span>✓ Free tasting</span><span>✓ Fresh cooked daily</span><span>✓ Easy reservation</span></div>
    </div>
    <div class="h-64 rounded-2xl bg-[#F5D5C8] flex items-center justify-center text-7xl">🍲</div>
</section>

<section id="packages" class="max-w-6xl mx-auto px-5 text-center">
    <p class="text-xs tracking-widest text-brand">CHOOSE YOUR HANDAAN</p>
    <h2 class="text-3xl font-bold mt-1">A package for every kind of gathering</h2>
    <div class="flex flex-wrap justify-center gap-2 mt-4">
        @foreach($filters as $f)
            <a href="{{ route('packages', ['filter' => $f]) }}#packages"
               class="text-xs px-4 py-2 rounded-full {{ $selected === $f ? 'bg-brand text-white' : 'bg-white' }}">{{ $f }}</a>
        @endforeach
    </div>

    <div class="grid md:grid-cols-3 gap-5 mt-8 text-left">
        @foreach($packages as $p)
            <div class="bg-white rounded-2xl overflow-hidden border-2 {{ $p['featured'] ? 'border-brand' : 'border-transparent' }}">
                <div class="relative h-36 bg-[#F5D5C8] flex items-center justify-center text-5xl">
                    🍽
                    @if($p['featured'])<span class="absolute left-3 top-3 bg-brand text-white text-[10px] px-3 py-1 rounded-full">MOST POPULAR</span>@endif
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-lg">{{ $p['name'] }}</h3>
                    <p class="text-xs text-black/60">{{ $p['desc'] }}</p>
                    <p class="mt-3"><span class="text-2xl font-extrabold text-brand">₱{{ number_format($p['price']) }}</span>
                        <span class="text-xs text-black/40 line-through ml-2">₱{{ number_format($p['was']) }}</span></p>
                    <ul class="mt-3 space-y-1 text-xs">
                        @foreach($p['perks'] as $perk)<li class="flex gap-2"><span class="text-brand">✔</span>{{ $perk }}</li>@endforeach
                    </ul>
                    <a href="{{ route('catering.request', ['pax' => $p['pax'], 'package' => $p['name']]) }}"
                       class="block text-center mt-4 py-2 rounded-full text-sm {{ $p['featured'] ? 'bg-brand text-white' : 'bg-band text-brand' }}">Choose Package</a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="bg-band rounded-xl p-4 mt-6 flex flex-wrap items-center justify-between gap-3 text-left">
        <div><p class="font-bold text-sm">Need a custom handaan?</p><p class="text-xs text-black/60">We can adjust dishes and headcount to fit your budget.</p></div>
        <a href="{{ route('catering.request') }}" class="bg-brand text-white text-xs px-4 py-2 rounded-full">Request a custom quote</a>
    </div>
</section>

{{-- Compare --}}
<section class="bg-band/50 mt-12 py-12">
    <div class="max-w-6xl mx-auto px-5 grid md:grid-cols-3 gap-8 items-start">
        <div>
            <p class="text-xs tracking-widest text-brand">COMPARE</p>
            <h2 class="text-3xl font-bold mt-1">More guests, more handaan value.</h2>
            <p class="text-sm text-black/60 mt-2">Bigger packages lower your cost per guest.</p>
        </div>
        <div class="md:col-span-2 overflow-x-auto">
            <table class="w-full text-sm bg-white border border-line">
                <thead><tr class="bg-band"><th class="p-3"></th><th class="p-3 text-left">Salo-Salo</th><th class="p-3 text-left bg-brand text-white">Family Fiesta</th><th class="p-3 text-left">Barangay Handaan</th></tr></thead>
                <tbody class="[&_td]:p-3 [&_td]:border [&_td]:border-line">
                    @foreach([['Guests served', '10–12', '20–25', '50–60'], ['Ulam dishes', '3', '4', '6'], ['Dessert', '—', 'Included', 'Included'], ['Delivery', 'Pickup', 'Free in Tayug', 'Free + setup'], ['Service crew', '—', '—', '4 hours']] as $r)
                        <tr><td class="font-semibold">{{ $r[0] }}</td><td>{{ $r[1] }}</td><td>{{ $r[2] }}</td><td>{{ $r[3] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

{{-- Kitchen --}}
<section class="max-w-6xl mx-auto px-5 py-12 text-center">
    <h2 class="text-3xl font-bold">From our kitchen to your celebration</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-6 text-left">
        @foreach([['🐟', 'Fresh daily prep', 'Cooked the same day with local ingredients.'], ['❤', 'Family recipes', 'Handed down from Lola, never from a packet.'], ['🚚', 'On-time delivery', 'Hot food, delivered to your venue on schedule.'], ['📅', 'Flexible changes', 'Adjust dishes or headcount up to 3 days before.']] as [$i, $t, $d])
            <div class="bg-white rounded-xl p-4"><div class="w-9 h-9 rounded-lg bg-band flex items-center justify-center">{{ $i }}</div><h3 class="font-bold text-sm mt-3">{{ $t }}</h3><p class="text-xs text-black/60 mt-1">{{ $d }}</p></div>
        @endforeach
    </div>
</section>

{{-- FAQ --}}
<section class="max-w-4xl mx-auto px-5 grid md:grid-cols-3 gap-8">
    <div><p class="text-xs tracking-widest text-brand">FAQ</p><h2 class="text-3xl font-bold mt-1">Questions from the family table</h2></div>
    <div class="md:col-span-2 space-y-2">
        @foreach([['How far ahead should I reserve?', 'We suggest at least 3 days for trays and 2 weeks for buffet packages.'], ['Can I change dishes?', 'Yes, swap dishes within the same price range up to 3 days before your date.'], ['Do you serve outside Tayug?', 'We deliver across nearby Pangasinan towns. A small fee applies beyond Tayug.'], ['What payment do you accept?', 'GCash, Maya, cash, and bank transfer. A deposit confirms your booking.']] as [$q, $a])
            <details class="bg-white rounded-xl px-4 py-3"><summary class="font-semibold text-sm cursor-pointer">{{ $q }}</summary><p class="text-xs text-black/60 mt-2">{{ $a }}</p></details>
        @endforeach
    </div>
</section>

{{-- CTA --}}
<section class="max-w-6xl mx-auto px-5 py-12">
    <div class="bg-[#9B2412] text-white rounded-2xl p-8 flex flex-wrap items-center justify-between gap-6">
        <div class="max-w-lg">
            <p class="text-xs tracking-widest text-white/70">READY TO RESERVE?</p>
            <h2 class="text-3xl font-bold mt-1">Bring Lola's table to your next celebration.</h2>
            <p class="text-white/70 text-sm mt-2">Tell us your date and headcount and we will prepare a tailored quote within the day.</p>
            <a href="{{ route('catering.request') }}" class="inline-block bg-white text-brand px-5 py-2 rounded-full text-sm mt-4">Start Your Package Order</a>
        </div>
        <div class="w-64 h-40 rounded-xl bg-white/10 flex items-center justify-center text-5xl">🍽</div>
    </div>
</section>
@endsection
