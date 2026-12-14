@extends('layouts.app')

@section('title', "Catering · Lola's Tapsilogan")

@section('content')
{{-- Hero --}}
<section class="max-w-6xl mx-auto px-5 py-12 grid md:grid-cols-2 gap-10 items-center">
    <div>
        <span class="bg-band text-brand text-xs font-semibold rounded-full px-3 py-1">Now booking fiestas &amp; events</span>
        <h1 class="text-4xl md:text-5xl font-extrabold leading-tight mt-4">Tayug Fiesta &amp; Event Catering<br><span class="text-brand">by Lola's Tapsilogan</span></h1>
        <p class="text-black/60 mt-4">Authentic Pangasinan home cooking, scaled for your celebration. Hearty bilao trays, buffet lines and full-service packages, made fresh by Lola's kitchen.</p>
        <div class="flex flex-wrap gap-3 mt-6">
            <a href="{{ route('catering.request') }}" class="bg-brand text-white px-6 py-3 rounded-full">Get a Free Quote</a>
            <a href="{{ route('menu', ['category' => 'Bilao Trays']) }}" class="bg-white border border-line px-6 py-3 rounded-full">Browse Bilao Menu</a>
        </div>
        <div class="flex flex-wrap gap-3 mt-6 text-xs">
            @foreach([['5,000+', 'guests served'], ['20 yrs', 'in Tayug'], ['Free', 'local delivery']] as [$v, $l])
                <div class="bg-white rounded-xl px-4 py-2"><p class="font-bold text-sm">{{ $v }}</p><p class="text-black/50">{{ $l }}</p></div>
            @endforeach
        </div>
    </div>
    <div class="grid grid-cols-2 gap-3">
        <div class="col-span-2 h-44 rounded-2xl bg-[#F5D5C8] flex items-center justify-center text-5xl">🍲</div>
        <div class="h-28 rounded-2xl bg-[#F5D5C8] flex items-center justify-center text-3xl">🍳</div>
        <div class="h-28 rounded-2xl bg-[#F5D5C8] flex items-center justify-center text-3xl">🥘</div>
    </div>
</section>

{{-- Filters --}}
<section class="max-w-6xl mx-auto px-5">
    <div class="flex flex-wrap gap-2">
        @foreach($events as $e)
            <a href="{{ route('catering.index', ['event' => $e]) }}"
               class="text-xs px-4 py-2 rounded-full {{ $selected === $e ? 'bg-brand text-white' : 'bg-white' }}">{{ $e }}</a>
        @endforeach
    </div>
</section>

{{-- Tiers --}}
<section class="max-w-6xl mx-auto px-5 py-10">
    <p class="text-xs tracking-widest text-brand">PACKAGES &amp; BILAO TRAYS</p>
    <h2 class="text-3xl font-bold mt-1">Signature Tayug Catering Tiers</h2>
    <p class="text-black/60 mt-1">Pick a package, then we tailor it to your headcount and venue.</p>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5 mt-6">
        @foreach($tiers as $t)
            <div class="bg-white rounded-2xl overflow-hidden flex flex-col">
                <div class="relative h-36 bg-[#F5D5C8] flex items-center justify-center text-5xl">
                    🍽
                    <span class="absolute left-3 top-3 bg-brand text-white text-[10px] px-3 py-1 rounded-full">{{ strtoupper($t['events'][0]) }}</span>
                    <span class="absolute right-3 bottom-3 bg-white rounded-lg px-3 py-1 text-right text-brand font-bold text-sm"><span class="block text-[9px] text-black/50 font-normal">from</span>₱{{ number_format($t['price']) }}</span>
                </div>
                <div class="p-4 flex-1 flex flex-col">
                    <h3 class="font-bold text-lg">{{ $t['name'] }}</h3>
                    <p class="text-xs text-black/60 mt-1">{{ $t['desc'] }}</p>
                    <p class="text-xs text-brand font-semibold mt-2">{{ $t['serves'] }}</p>
                    <ul class="mt-3 space-y-1 text-xs flex-1">
                        @foreach($t['perks'] as $p)<li class="flex gap-2"><span class="text-brand">✔</span>{{ $p }}</li>@endforeach
                    </ul>
                    <a href="{{ route('catering.request', ['pax' => $t['pax'], 'package' => $t['name']]) }}"
                       class="mt-4 text-center bg-brand text-white text-sm py-2 rounded-lg">Book Package</a>
                </div>
            </div>
        @endforeach

        {{-- Estimator --}}
        <div class="bg-band rounded-2xl p-5">
            <h3 class="font-bold text-lg">Quick Headcount Estimator</h3>
            <p class="text-xs text-black/60 mt-1">How many guests are you feeding?</p>
            <input id="guests" type="number" min="1" value="50" class="mt-3 w-full rounded-xl bg-white px-3 py-2 text-sm">
            <p class="font-bold mt-4" id="trays"></p>
            <p class="text-xs text-brand" id="cost"></p>
            <a id="quoteLink" href="{{ route('catering.request') }}" class="block text-center bg-brand text-white text-sm py-2 rounded-lg mt-4">Request this quote</a>
        </div>
    </div>
</section>

{{-- Custom CTA --}}
<section class="max-w-6xl mx-auto px-5">
    <div class="bg-band rounded-2xl p-7 flex flex-wrap items-center justify-between gap-4">
        <div class="max-w-xl">
            <h3 class="text-2xl font-bold">Need a customized package or specific headcount?</h3>
            <p class="text-black/60 text-sm mt-1">Tell us your date, venue and budget. Lola will build a menu that fits, from 10 to 300 guests.</p>
        </div>
        <a href="{{ route('catering.request') }}" class="bg-brand text-white px-5 py-3 rounded-full text-sm">Request Custom Catering</a>
    </div>
</section>

{{-- How it works --}}
<section class="max-w-6xl mx-auto px-5 py-12 text-center">
    <p class="text-xs tracking-widest text-brand">SIMPLE BOOKING</p>
    <h2 class="text-3xl font-bold mt-1">How Lola's Catering Works</h2>
    <div class="grid md:grid-cols-3 gap-5 mt-8">
        @foreach([['1', 'Pick a Package or Headcount', 'Choose a tier above or tell us how many guests you expect.'], ['2', 'Lock Your Date & Details', 'We confirm the menu, delivery time and venue, then take a deposit.'], ['3', 'We Cook, Deliver & Set Up', "Lola's kitchen prepares everything fresh and delivers it hot."]] as [$n, $t, $d])
            <div class="bg-white rounded-2xl p-6">
                <div class="w-9 h-9 mx-auto rounded-full bg-brand text-white font-bold flex items-center justify-center">{{ $n }}</div>
                <h3 class="font-bold mt-3">{{ $t }}</h3>
                <p class="text-xs text-black/60 mt-1">{{ $d }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Reviews --}}
<section class="max-w-6xl mx-auto px-5">
    <p class="text-xs tracking-widest text-brand">CUSTOMER STORIES</p>
    <h2 class="text-3xl font-bold mt-1">Loved by Pangasinan Families &amp; Teams</h2>
    <div class="grid md:grid-cols-3 gap-5 mt-6">
        @foreach([['The Santos family', 'Family reunion · 70 guests', 'Everything arrived hot and on time. Our relatives are still talking about the kare-kare!'], ['Brgy. Poblacion Council', 'Barangay fiesta · 150 guests', "Lola's buffet fed the whole barangay with no stress. Highly recommended."], ['Mia R.', 'Birthday · 40 guests', 'Generous portions and friendly service. The silog bilao was a hit.']] as [$n, $e, $q])
            <div class="bg-white rounded-2xl p-5">
                <p class="text-amber-500 text-sm">★★★★★</p>
                <p class="text-sm mt-2">{{ $q }}</p>
                <hr class="my-4 border-line">
                <p class="font-bold text-xs">{{ $n }}</p><p class="text-[11px] text-black/50">{{ $e }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- FAQ --}}
<section class="max-w-2xl mx-auto px-5 py-12">
    <h2 class="text-2xl font-bold text-center">Frequently Asked Catering Questions</h2>
    <div class="mt-5 space-y-2">
        @foreach([['How far in advance should I book catering?', 'We recommend 3–7 days for trays and 2–3 weeks for fiesta buffets, especially in peak season.'], ['Do you deliver outside Tayug?', 'Yes. We deliver to nearby Pangasinan towns. A small delivery fee applies beyond Tayug.'], ['Are cooking utensils and setup provided?', 'Buffet packages include chafing dishes, serving utensils and crew. Trays come with serving spoons.']] as [$q, $a])
            <details class="bg-white rounded-xl px-4 py-3">
                <summary class="font-semibold text-sm cursor-pointer">{{ $q }}</summary>
                <p class="text-xs text-black/60 mt-2">{{ $a }}</p>
            </details>
        @endforeach
    </div>
</section>

<script>
    const g = document.getElementById('guests');
    function est() {
        const n = Math.max(1, parseInt(g.value) || 0);
        document.getElementById('trays').textContent = 'About ' + Math.ceil(n / 10) + ' bilao tray' + (Math.ceil(n / 10) === 1 ? '' : 's');
        document.getElementById('cost').textContent = 'Estimated from ₱' + (n * 240).toLocaleString() + ' (₱240 per guest)';
        document.getElementById('quoteLink').href = "{{ route('catering.request') }}?pax=" + Math.max(10, n);
    }
    g.addEventListener('input', est); est();
</script>
@endsection
