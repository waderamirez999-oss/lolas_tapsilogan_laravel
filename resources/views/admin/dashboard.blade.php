@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
@php $statusColors = ['bg-band text-brand', 'bg-amber-100 text-amber-800', 'bg-green-100 text-green-700', 'bg-gray-100 text-gray-600']; @endphp

<div class="bg-band rounded-2xl p-5 flex flex-wrap items-center gap-4 border border-line">
    <div class="w-12 h-12 rounded-full bg-brown text-white flex items-center justify-center text-xl">🍴</div>
    <div class="flex-1">
        <p class="font-bold text-lg">Good day, {{ auth()->user()->name }}!</p>
        <p class="text-xs text-black/60">The kitchen is open · {{ $queue->count() ? 'orders are waiting in the queue.' : 'no orders waiting right now.' }}</p>
    </div>
    <a href="{{ route('admin.kitchen') }}" class="border border-brand text-brand rounded-full px-4 py-2 text-sm">Open Queue</a>
</div>

<div class="grid grid-cols-2 lg:grid-cols-5 gap-3 mt-4">
    @foreach($stats as [$label, $value, $note, $color])
        <div class="bg-white rounded-xl p-4 border border-line">
            <p class="text-[11px] text-black/50">{{ $label }}</p>
            <p class="text-2xl font-extrabold">{{ $value }}</p>
            <p class="text-[10px] {{ $color }}">{{ $note }}</p>
        </div>
    @endforeach
</div>

<div class="grid lg:grid-cols-5 gap-4 mt-4">
    <div class="lg:col-span-3 space-y-4">
        {{-- Live orders --}}
        <div class="bg-white rounded-2xl p-5 border border-line">
            <h2 class="font-bold">Live Orders</h2>
            <div class="divide-y divide-line mt-3 text-sm">
                @forelse($recent as $o)
                    <a href="{{ route('admin.kitchen', ['order' => $o->id]) }}" class="flex items-center gap-3 py-3 hover:bg-cream -mx-2 px-2 rounded-lg">
                        <span class="w-24 font-bold text-xs">{{ $o->reference }}</span>
                        <span class="flex-1 truncate">{{ $o->customer }}</span>
                        <span class="w-16 text-xs text-black/50 hidden sm:block">{{ $o->items_count }} items</span>
                        <span class="w-20 font-bold text-brand text-right">₱{{ number_format($o->total) }}</span>
                        <span class="text-[10px] px-2 py-1 rounded-full {{ $statusColors[$o->status] }}">{{ $o->status_label }}</span>
                    </a>
                @empty
                    <p class="py-6 text-center text-black/50">No orders yet. Place one on the website to see it here.</p>
                @endforelse
            </div>
        </div>

        {{-- Chart --}}
        @php $max = max(1, $sales->max('total')); @endphp
        <div class="bg-white rounded-2xl p-5 border border-line">
            <h2 class="font-bold">Sales This Week</h2>
            <div class="flex items-end gap-3 h-40 mt-4">
                @foreach($sales as $i => $d)
                    <div class="flex-1 flex flex-col items-center justify-end h-full" title="₱{{ number_format($d['total']) }}">
                        <div class="w-full rounded-t {{ $i === 6 ? 'bg-brand' : 'bg-[#E9B5A8]' }}" style="height: {{ max(3, $d['total'] / $max * 100) }}%"></div>
                        <span class="text-[10px] text-black/50 mt-1">{{ $d['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Top items --}}
        <div class="bg-white rounded-2xl p-5 border border-line">
            <h2 class="font-bold">Top Menu Items Today</h2>
            <div class="grid grid-cols-3 gap-3 mt-3">
                @forelse($top as $t)
                    <div>
                        <div class="h-20 rounded-lg bg-[#F5D5C8] flex items-center justify-center text-2xl">🍽</div>
                        <p class="font-bold text-xs mt-2">{{ $t->dish->name ?? 'Dish' }}</p>
                        <p class="text-[11px] text-brand">{{ $t->sold }} sold</p>
                    </div>
                @empty
                    <p class="col-span-3 text-sm text-black/50">No orders yet today.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white rounded-2xl p-5 border border-line">
            <div class="flex justify-between"><h2 class="font-bold">Kitchen Queue</h2><span class="bg-band text-brand text-[10px] px-3 py-1 rounded-full">{{ $queue->count() }} shown</span></div>
            @forelse($queue as $q)
                <a href="{{ route('admin.kitchen', ['order' => $q->id]) }}" class="block bg-cream rounded-xl p-3 mt-2 text-sm">
                    <div class="flex justify-between"><b>{{ $q->reference }}</b><span class="text-[10px] text-brand">{{ $q->status_label }} · {{ $q->created_at->diffForHumans(null, true) }}</span></div>
                    <p class="text-xs text-black/60 truncate">{{ $q->items->map(fn ($i) => $i->qty . '× ' . \Illuminate\Support\Str::before($i->name, ' ('))->implode(', ') }}</p>
                </a>
            @empty
                <p class="text-sm text-black/50 mt-3">Nothing cooking.</p>
            @endforelse
            <a href="{{ route('admin.kitchen') }}" class="block text-center bg-brand text-white rounded-lg py-2 text-sm mt-3">Open Kitchen Queue</a>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-line text-sm">
            <h2 class="font-bold">Alerts</h2>
            @if($toVerify)<a href="{{ route('admin.payments') }}" class="block mt-3 text-brand font-semibold">💳 {{ $toVerify }} GCash payment{{ $toVerify === 1 ? '' : 's' }} to verify →</a>@endif
            <p class="mt-3">🔔 {{ $newOrders }} new order{{ $newOrders === 1 ? '' : 's' }} waiting</p>
            <p class="mt-2">📝 {{ $pendingQuotes }} catering quote{{ $pendingQuotes === 1 ? '' : 's' }} to send</p>
            @foreach($upcoming as $u)
                <p class="mt-2">📅 {{ $u->event_type }} · {{ $u->event_date->format('M j') }} ({{ $u->pax }} pax)</p>
            @endforeach
        </div>
    </div>
</div>
@endsection
