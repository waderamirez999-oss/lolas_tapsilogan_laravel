@extends('admin.layout')

@section('title', 'Catering & Events')

@section('content')
@php
    $labels = ['Pending quote', 'Confirmed', 'Completed'];
    $pill = ['bg-band text-brand', 'bg-green-100 text-green-700', 'bg-gray-100 text-gray-600'];
    $actions = ['Confirm Booking', 'Mark Completed'];
@endphp

<div class="bg-band rounded-2xl border border-line p-5">
    <h2 class="text-xl font-extrabold">Catering &amp; Events Manager</h2>
    <p class="text-xs text-black/60">Requests from the website appear here. Adjust the quote, then confirm the booking.</p>
</div>

<div class="flex flex-wrap gap-2 mt-4">
    @foreach(['all' => 'All Events', '0' => 'Pending Quote', '1' => 'Confirmed', '2' => 'Completed'] as $key => $label)
        <a href="{{ route('admin.catering', ['status' => $key]) }}"
           class="text-xs px-4 py-2 rounded-full {{ (string) $filter === (string) $key ? 'bg-brown text-white' : 'bg-white' }}">{{ $label }}</a>
    @endforeach
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mt-4">
    @foreach([['Event Revenue', '₱' . number_format($revenue), '💰'], ['Requests', $count, '📅'], ['Guests (booked)', $guests, '👥'], ['Pending Quotes', $pending, '📝']] as [$l, $v, $i])
        <div class="bg-white rounded-xl border border-line p-4 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-band flex items-center justify-center">{{ $i }}</div>
            <div><p class="text-[10px] text-black/50">{{ $l }}</p><p class="text-xl font-extrabold">{{ $v }}</p></div>
        </div>
    @endforeach
</div>

<div class="grid lg:grid-cols-5 gap-4 mt-4">
    <div class="lg:col-span-3 space-y-4">
        @forelse($events as $e)
            <div class="bg-white rounded-2xl border border-line p-5">
                <div class="flex items-center gap-2">
                    <span class="text-[10px] font-bold px-2 py-1 rounded-full {{ $pill[$e->status] }}">{{ strtoupper($labels[$e->status]) }}</span>
                    <span class="text-xs text-black/50">{{ $e->event_date->format('M j, Y') }}{{ $e->event_time ? ' · ' . $e->event_time : '' }}</span>
                </div>
                <h3 class="font-bold text-lg mt-2">{{ $e->event_type }} · {{ $e->pax }} guests</h3>
                <p class="text-xs text-black/60">Host: {{ $e->customer }} · <a class="text-brand underline" href="tel:{{ $e->phone }}">{{ $e->phone }}</a>{{ $e->email ? ' · ' . $e->email : '' }}</p>
                <div class="grid sm:grid-cols-3 gap-2 mt-3 text-xs">
                    <div class="bg-cream rounded-lg p-3"><p class="text-[9px] text-black/50">Venue</p><b>{{ $e->venue ?: '—' }}</b></div>
                    <div class="bg-cream rounded-lg p-3"><p class="text-[9px] text-black/50">Service</p><b>{{ $e->service ?: '—' }}</b></div>
                    <div class="bg-cream rounded-lg p-3"><p class="text-[9px] text-black/50">Menu</p><b>{{ $e->dishes ? implode(', ', $e->dishes) : '—' }}</b></div>
                </div>
                @if($e->notes)<p class="text-xs bg-band rounded-lg p-3 mt-3">📝 {{ $e->notes }}</p>@endif
                <hr class="my-4 border-line">
                @if($e->status < 2)
                    <form method="POST" action="{{ route('admin.catering.status', $e) }}" class="flex flex-wrap items-end justify-between gap-3">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="{{ $e->status + 1 }}">
                        <div>
                            <label class="text-[10px] text-black/50">Quoted total (₱)</label>
                            <input name="total" type="number" min="0" step="1" value="{{ (int) $e->total }}"
                                   class="block w-36 rounded-lg bg-cream px-3 py-2 text-lg font-extrabold text-brand">
                        </div>
                        <button class="bg-brand text-white text-sm px-4 py-2 rounded-lg">{{ $actions[$e->status] }}</button>
                    </form>
                @else
                    <p class="text-sm"><span class="text-black/50">Final total:</span> <b class="text-brand text-lg">₱{{ number_format($e->total) }}</b></p>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-line p-10 text-center text-black/50">No catering requests here yet.</div>
        @endforelse
    </div>

    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl border border-line p-5">
            <h3 class="font-bold">Upcoming Schedule</h3>
            @forelse($upcoming as $u)
                <div class="flex gap-3 mt-3 text-sm">
                    <div class="w-9 h-9 rounded-full bg-band flex items-center justify-center">📅</div>
                    <div><b>{{ $u->customer }}</b><p class="text-[11px] text-black/50">{{ $u->event_date->format('M j') }} · {{ $u->pax }} pax · {{ $labels[$u->status] }}</p></div>
                </div>
            @empty
                <p class="text-sm text-black/50 mt-3">Nothing scheduled.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
