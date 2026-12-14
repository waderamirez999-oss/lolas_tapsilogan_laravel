@extends('admin.layout')

@section('title', 'Menu Items')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex flex-wrap gap-2">
        <input name="q" value="{{ request('q') }}" placeholder="Search dishes…" class="rounded-xl border border-line bg-white px-3 py-2 text-sm">
        <select name="category" class="rounded-xl border border-line bg-white px-3 py-2 text-sm">
            <option value="">All categories</option>
            @foreach($categories as $c)<option @selected(request('category') === $c)>{{ $c }}</option>@endforeach
        </select>
        <button class="bg-brown text-white text-sm px-4 rounded-xl">Filter</button>
    </form>
    <a href="{{ route('admin.dishes.create') }}" class="bg-brand text-white text-sm px-5 py-2 rounded-full">＋ Add dish</a>
</div>

<div class="bg-white rounded-2xl border border-line mt-4 overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-band text-left text-xs">
            <tr><th class="p-3">Dish</th><th class="p-3">Category</th><th class="p-3">Price</th><th class="p-3">On website</th><th class="p-3"></th></tr>
        </thead>
        <tbody class="divide-y divide-line">
            @forelse($dishes as $d)
                <tr class="{{ $d->available ? '' : 'opacity-50' }}">
                    <td class="p-3">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-lg bg-[#F5D5C8] overflow-hidden flex items-center justify-center shrink-0">
                                @if($d->image_url)<img src="{{ $d->image_url }}" class="w-full h-full object-cover" alt="">@else 🍽 @endif
                            </div>
                            <div><p class="font-bold">{{ $d->name }} @if($d->spicy)<span class="text-[9px] bg-brand text-white rounded-full px-2 ml-1">SPICY</span>@endif</p>
                                <p class="text-[11px] text-black/50 max-w-xs truncate">{{ $d->description }}</p></div>
                        </div>
                    </td>
                    <td class="p-3">{{ $d->category }}</td>
                    <td class="p-3 font-bold text-brand">₱{{ number_format($d->price) }}</td>
                    <td class="p-3">
                        <form method="POST" action="{{ route('admin.dishes.toggle', $d) }}">@csrf @method('PATCH')
                            <button class="text-xs px-3 py-1 rounded-full {{ $d->available ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ $d->available ? 'Visible' : 'Hidden' }}</button>
                        </form>
                    </td>
                    <td class="p-3 whitespace-nowrap text-right">
                        <a href="{{ route('admin.dishes.edit', $d) }}" class="text-brand underline text-xs mr-3">Edit</a>
                        <form method="POST" action="{{ route('admin.dishes.destroy', $d) }}" class="inline" onsubmit="return confirm('Delete {{ addslashes($d->name) }}?')">@csrf @method('DELETE')
                            <button class="text-xs text-black/50 underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-8 text-center text-black/50">No dishes found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
