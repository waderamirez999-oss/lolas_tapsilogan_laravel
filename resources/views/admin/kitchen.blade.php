@extends('admin.layout')

@section('title', 'Kitchen Queue')

@push('head')
    {{-- New orders appear on their own --}}
    <meta http-equiv="refresh" content="30">
@endpush

@section('content')
@php
    $labels = ['New', 'Cooking', 'Ready'];
    $actions = ['Start Cooking', 'Mark Ready', 'Hand Over'];
    $dots = ['bg-brand', 'bg-amber-600', 'bg-green-600'];
    $left = ['border-brand', 'border-amber-600', 'border-green-600'];
@endphp

<div class="flex flex-wrap gap-3">
    @foreach($labels as $i => $l)
        <div class="bg-white rounded-xl border border-line px-5 py-3 flex items-center gap-3">
            <span class="w-3 h-3 rounded-full {{ $dots[$i] }}"></span>
            <span class="text-2xl font-extrabold">{{ $counts[$i] }}</span><span class="text-xs text-black/50">{{ $l }}</span>
        </div>
    @endforeach
</div>

<div class="flex flex-wrap gap-2 mt-4">
    @foreach(['all' => 'All', 'new' => 'New', 'cooking' => 'Cooking', 'ready' => 'Ready'] as $key => $label)
        <a href="{{ route('admin.kitchen', ['filter' => $key]) }}"
           class="text-xs px-4 py-2 rounded-full {{ $filter === $key ? 'bg-brand text-white' : 'bg-white' }}">{{ $label }}</a>
    @endforeach
</div>

<div class="grid lg:grid-cols-5 gap-4 mt-4">
    <div class="lg:col-span-3 space-y-3">
        @forelse($list as $o)
            <div class="bg-white rounded-xl border-l-4 {{ $left[$o->status] }} p-4 flex items-center gap-4 {{ $selected && $selected->id === $o->id ? 'ring-2 ring-brand/30' : '' }}">
                <a href="{{ route('admin.kitchen', ['filter' => $filter, 'order' => $o->id]) }}" class="flex-1 min-w-0">
                    <div class="flex items-center gap-2">
                        <b>{{ $o->reference }}</b>
                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-band text-brand">{{ $o->status_label }}</span>
                    </div>
                    <p class="text-[11px] text-black/50">{{ $o->customer }} · {{ $o->type }}</p>
                    <p class="text-sm truncate">{{ $o->items->map(fn ($i) => $i->qty . '× ' . \Illuminate\Support\Str::before($i->name, ' ('))->implode(', ') }}</p>
                </a>
                <div class="text-right">
                    <p class="text-[11px] text-black/50">{{ $o->created_at->format('g:i A') }}</p>
                    <form method="POST" action="{{ route('admin.orders.status', $o) }}" class="mt-1">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="{{ $o->status + 1 }}">
                        <button class="bg-brand text-white text-xs px-3 py-2 rounded-lg whitespace-nowrap">{{ $actions[$o->status] }}</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-line p-10 text-center text-black/50">No orders here right now. 🎉</div>
        @endforelse
    </div>

    <div class="lg:col-span-2">
        @if($selected)
            <div class="bg-white rounded-2xl border border-line p-5 lg:sticky lg:top-4">
                <div class="flex justify-between items-start">
                    <p class="font-bold text-lg">{{ $selected->reference }}</p>
                    <span class="text-[10px] px-2 py-1 rounded-full bg-band text-brand">{{ $selected->status_label }}</span>
                </div>
                <p class="text-xs text-black/60 mt-1">{{ $selected->customer }} · {{ $selected->type }}</p>
                <p class="text-xs mt-1"><a href="tel:{{ $selected->phone }}" class="text-brand underline">{{ $selected->phone }}</a></p>
                @if($selected->type === 'Delivery')<p class="text-xs text-black/60 mt-1">📍 {{ $selected->address }}</p>@endif
                <hr class="my-4 border-line">
                <p class="text-[10px] tracking-widest text-black/50">ITEMS</p>
                @foreach($selected->items as $it)
                    <div class="flex gap-3 mt-2 text-sm">
                        <div class="w-9 h-9 rounded-lg bg-[#F5D5C8] flex items-center justify-center">🍽</div>
                        <div class="flex-1"><b>{{ $it->qty }}× {{ \Illuminate\Support\Str::before($it->name, ' (') }}</b>
                            @if(str_contains($it->name, ' ('))<p class="text-[11px] text-black/50">{{ \Illuminate\Support\Str::between($it->name, ' (', ')') }}</p>@endif</div>
                    </div>
                @endforeach
                @if($selected->notes)
                    <p class="bg-band rounded-lg p-3 text-xs mt-4">📝 Customer note: {{ $selected->notes }}</p>
                @endif
                <div class="flex justify-between mt-4 text-sm"><span class="text-black/60">Total</span><b class="text-brand">₱{{ number_format($selected->total, 2) }}</b></div>
                <p class="text-[11px] text-black/50 mt-1">Payment: {{ $selected->payment }} · {{ $selected->payment_label }}</p>
                <a href="{{ route('order.track', $selected) }}" target="_blank" class="text-xs underline text-brand block mt-3">Customer tracker ↗ (only opens for the customer)</a>
            </div>
        @endif
    </div>
</div>
@endsection
