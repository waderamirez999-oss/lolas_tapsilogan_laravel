@extends('layouts.app')

@section('title', "Catering Request · Lola's Tapsilogan")

@section('content')
<section class="max-w-6xl mx-auto px-5 py-8">
    <h1 class="text-3xl md:text-4xl font-extrabold text-brand">Catering Reservation &amp; Custom Quotation</h1>
    <p class="text-black/60 mt-1">Tell us about your event and build your package. We will confirm your official quotation within 24 hours.</p>

    @if($errors->any())
        <div class="bg-band text-brand text-sm rounded-xl p-3 mt-4">
            <ul class="list-disc ml-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form id="cform" method="POST" action="{{ route('catering.store') }}" class="grid lg:grid-cols-5 gap-6 mt-6">
        @csrf
        <input type="hidden" name="package" value="{{ old('package', $package) }}">

        <div class="lg:col-span-3 space-y-5">
            {{-- 1 --}}
            <div class="bg-white rounded-2xl p-5">
                <h2 class="font-bold">1. Customer Contact Information</h2>
                <div class="grid sm:grid-cols-2 gap-3 mt-3 text-sm">
                    <div class="sm:col-span-2"><label class="text-xs text-black/60">Full name *</label>
                        <input name="customer" value="{{ old('customer') }}" class="w-full rounded-xl bg-cream px-3 py-2" placeholder="Maria Clara Santos"></div>
                    <div><label class="text-xs text-black/60">Mobile number *</label>
                        <input name="phone" value="{{ old('phone') }}" class="w-full rounded-xl bg-cream px-3 py-2" placeholder="0917 555 1234"></div>
                    <div><label class="text-xs text-black/60">Email (optional)</label>
                        <input name="email" type="email" value="{{ old('email') }}" class="w-full rounded-xl bg-cream px-3 py-2"></div>
                </div>
            </div>

            {{-- 2 --}}
            <div class="bg-white rounded-2xl p-5">
                <h2 class="font-bold">2. Event Date &amp; Schedule</h2>
                <div class="grid sm:grid-cols-3 gap-3 mt-3 text-sm">
                    <div><label class="text-xs text-black/60">Event type</label>
                        <select name="event_type" class="w-full rounded-xl bg-cream px-3 py-2">
                            @foreach($cfg['events'] as $e)<option @selected(old('event_type') === $e)>{{ $e }}</option>@endforeach
                        </select></div>
                    <div><label class="text-xs text-black/60">Event date *</label>
                        <input type="date" name="event_date" min="{{ now()->toDateString() }}" value="{{ old('event_date') }}" class="w-full rounded-xl bg-cream px-3 py-2"></div>
                    <div><label class="text-xs text-black/60">Serving time</label>
                        <select name="event_time" class="w-full rounded-xl bg-cream px-3 py-2">
                            @foreach($cfg['times'] as $t)<option @selected(old('event_time', '12:00 NN') === $t)>{{ $t }}</option>@endforeach
                        </select></div>
                    <div class="sm:col-span-3"><label class="text-xs text-black/60">Venue / delivery address</label>
                        <input name="venue" value="{{ old('venue') }}" class="w-full rounded-xl bg-cream px-3 py-2" placeholder="Street, barangay, town"></div>
                </div>
            </div>

            {{-- 3 --}}
            <div class="bg-white rounded-2xl p-5">
                <h2 class="font-bold">3. Package &amp; Headcount</h2>
                <div class="flex flex-wrap gap-2 mt-3">
                    @foreach($cfg['tiles'] as $n)
                        <button type="button" data-pax="{{ $n }}" class="tile border border-line rounded-xl px-4 py-2 text-sm text-center">
                            <b>{{ $n }} Pax</b><br><span class="text-[10px] text-brand">₱{{ number_format($n * $cfg['per_guest']) }}</span>
                        </button>
                    @endforeach
                </div>
                <div class="flex items-center justify-between bg-band rounded-xl px-4 py-2 mt-3 text-sm">
                    <span>Exact headcount</span>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="bump(-5)" class="text-xl px-2">−</button>
                        <input name="pax" type="number" min="10" max="1000" value="{{ old('pax', $pax) }}" class="w-16 text-center bg-white rounded-lg py-1 font-bold">
                        <button type="button" onclick="bump(5)" class="text-xl px-2">＋</button>
                    </div>
                </div>
            </div>

            {{-- 4 --}}
            <div class="bg-white rounded-2xl p-5">
                <h2 class="font-bold">4. Your Signature Dishes</h2>
                <div class="grid sm:grid-cols-2 gap-3 mt-3">
                    @foreach($cfg['dishes'] as $name => $d)
                        <label class="flex gap-3 border border-line rounded-xl p-3 cursor-pointer has-[:checked]:border-brand has-[:checked]:bg-cream">
                            <input type="checkbox" name="dishes[]" value="{{ $name }}" class="accent-[#B5321F] mt-1"
                                   @checked(in_array($name, old('dishes', $loop->index < 4 ? [$name] : [])))>
                            <span class="flex-1 text-sm"><b>{{ $name }}</b><br><span class="text-[11px] text-black/50">{{ $d['desc'] }}</span></span>
                            @if($d['badge'])<span class="text-[9px] bg-band text-brand rounded-full px-2 h-fit py-0.5">{{ $d['badge'] }}</span>@endif
                        </label>
                    @endforeach
                </div>
                <label class="text-xs text-black/60 block mt-4">Special requests or allergy notes</label>
                <textarea name="notes" rows="3" class="w-full rounded-xl bg-cream px-3 py-2 text-sm" placeholder="e.g. less spicy, no peanuts for kare-kare…">{{ old('notes') }}</textarea>
            </div>

            {{-- 5 --}}
            <div class="bg-white rounded-2xl p-5">
                <h2 class="font-bold">5. Full Service &amp; Setup Format</h2>
                <div class="grid sm:grid-cols-3 gap-3 mt-3">
                    @foreach($cfg['services'] as $name => $s)
                        <label class="border border-line rounded-xl p-4 cursor-pointer has-[:checked]:border-brand has-[:checked]:bg-cream">
                            <input type="radio" name="service" value="{{ $name }}" class="accent-[#B5321F]" @checked(old('service', array_key_first($cfg['services'])) === $name)>
                            <p class="font-bold text-sm mt-2">{{ $name }}</p>
                            <p class="text-[11px] text-black/50 mt-1">{{ $s['desc'] }}</p>
                            <p class="text-xs text-brand font-semibold mt-2">{{ $s['label'] }}</p>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Summary --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm lg:sticky lg:top-20">
                <div class="bg-[#9B2412] text-white p-4">
                    <p class="text-[10px] tracking-widest text-white/70">LIVE ESTIMATE</p>
                    <p class="text-xl font-bold">Quotation Summary</p>
                </div>
                <div class="p-4 text-sm space-y-2">
                    <div class="flex justify-between"><span class="text-black/60">Base package (<span id="sPerGuest"></span> × <span id="sPax"></span>)</span><span id="sBase"></span></div>
                    <div class="flex justify-between"><span class="text-black/60">Selected dishes (<span id="sCount"></span>)</span><span id="sDish"></span></div>
                    <div class="flex justify-between"><span class="text-black/60" id="sSvcName"></span><span id="sSvc"></span></div>
                    <div class="flex justify-between"><span class="text-black/60">Delivery within Tayug</span><span class="text-green-700">Free</span></div>
                    <hr class="border-line">
                    <div class="flex justify-between items-end"><b>Estimated Total</b><span id="sTotal" class="text-3xl font-extrabold text-brand"></span></div>
                    <p class="bg-band rounded-xl p-3 text-[11px] text-black/60">A 30% deposit (<span id="sDeposit"></span>) confirms your booking. The final price may change with menu or venue adjustments.</p>
                    <button class="w-full bg-brand text-white rounded-full py-3 font-semibold">Submit Catering Request</button>
                </div>
                <div class="bg-band p-3 text-[11px]">Need help? Call Lola daily 6 AM – 10 PM</div>
            </div>
        </div>
    </form>
</section>

<script>
    const C = @json($cfg);
    const form = document.getElementById('cform');
    const peso = n => '₱' + Math.round(n).toLocaleString();

    function bump(n) { form.pax.value = Math.max(10, (parseInt(form.pax.value) || 0) + n); calc(); }

    function calc() {
        const pax = Math.max(10, parseInt(form.pax.value) || 10);
        let extra = 0, count = 0;
        form.querySelectorAll('input[name="dishes[]"]:checked').forEach(i => { extra += C.dishes[i.value].extra; count++; });
        const name = form.querySelector('input[name=service]:checked').value;
        const s = C.services[name];
        const svc = s.flat + s.per_guest * pax;
        const total = pax * C.per_guest + extra * pax + svc;

        sPerGuest.textContent = '₱' + C.per_guest; sPax.textContent = pax;
        sBase.textContent = peso(pax * C.per_guest);
        sCount.textContent = count; sDish.textContent = extra ? '+' + peso(extra * pax) : 'Included';
        sSvcName.textContent = name; sSvc.textContent = svc ? '+' + peso(svc) : 'Free';
        sTotal.textContent = peso(total); sDeposit.textContent = peso(total * 0.3);

        document.querySelectorAll('.tile').forEach(t => {
            const on = parseInt(t.dataset.pax) === pax;
            t.classList.toggle('border-brand', on); t.classList.toggle('bg-cream', on);
        });
    }
    document.querySelectorAll('.tile').forEach(t => t.addEventListener('click', () => { form.pax.value = t.dataset.pax; calc(); }));
    form.addEventListener('input', calc); form.addEventListener('change', calc);
    calc();
</script>
@endsection
