<div class="bg-white rounded-2xl p-3 flex flex-col">
    <a href="{{ route('food', $dish) }}" class="relative h-36 rounded-xl bg-[#F5D5C8] flex items-center justify-center text-brand text-4xl overflow-hidden">
        @if($dish->image_url)<img src="{{ $dish->image_url }}" alt="{{ $dish->name }}" class="absolute inset-0 w-full h-full object-cover">@else 🍽 @endif
        @if($dish->spicy)
            <span class="absolute left-2 top-2 bg-brand text-white text-[10px] px-2 py-0.5 rounded-full">SPICY</span>
        @endif
    </a>
    <div class="flex justify-between gap-2 mt-3">
        <h3 class="font-bold">{{ $dish->name }}</h3>
        <span class="text-brand font-bold">₱{{ number_format($dish->price) }}</span>
    </div>
    <p class="text-xs text-black/60 mt-1 flex-1">{{ $dish->description }}</p>
    <div class="flex gap-2 mt-3">
        <a href="{{ route('food', $dish) }}" class="flex-1 text-center border border-line text-sm py-2 rounded-lg hover:bg-band">Details</a>
        <form method="POST" action="{{ route('cart.add', $dish) }}" class="flex-1">
            @csrf
            <button class="w-full bg-brand text-white text-sm py-2 rounded-lg hover:opacity-90">Add to Cart</button>
        </form>
    </div>
</div>
