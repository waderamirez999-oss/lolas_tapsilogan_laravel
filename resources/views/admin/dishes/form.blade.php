@extends('admin.layout')

@section('title', $dish->exists ? 'Edit dish' : 'Add dish')

@section('content')
<form method="POST" enctype="multipart/form-data"
      action="{{ $dish->exists ? route('admin.dishes.update', $dish) : route('admin.dishes.store') }}"
      class="bg-white rounded-2xl border border-line p-6 max-w-2xl space-y-4">
    @csrf
    @if($dish->exists) @method('PUT') @endif

    @if($errors->any())
        <div class="bg-band text-brand text-sm rounded-xl p-3"><ul class="list-disc ml-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <div>
        <label class="text-xs text-black/60">Name *</label>
        <input name="name" value="{{ old('name', $dish->name) }}" class="w-full rounded-xl bg-cream px-3 py-2 text-sm">
    </div>
    <div>
        <label class="text-xs text-black/60">Short description *</label>
        <input name="description" value="{{ old('description', $dish->description) }}" class="w-full rounded-xl bg-cream px-3 py-2 text-sm" placeholder="Beef tapa, garlic rice, fried egg">
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label class="text-xs text-black/60">Price (₱) *</label>
            <input name="price" type="number" step="1" min="1" value="{{ old('price', $dish->price) }}" class="w-full rounded-xl bg-cream px-3 py-2 text-sm">
        </div>
        <div>
            <label class="text-xs text-black/60">Category *</label>
            <select name="category" class="w-full rounded-xl bg-cream px-3 py-2 text-sm">
                @foreach($categories as $c)<option @selected(old('category', $dish->category) === $c)>{{ $c }}</option>@endforeach
            </select>
        </div>
    </div>
    <div class="flex gap-6 text-sm">
        <label class="flex items-center gap-2"><input type="checkbox" name="spicy" value="1" @checked(old('spicy', $dish->spicy)) class="accent-[#B5321F]"> Spicy</label>
        <label class="flex items-center gap-2"><input type="checkbox" name="available" value="1" @checked(old('available', $dish->available)) class="accent-[#B5321F]"> Show on website</label>
    </div>
    <div>
        <label class="text-xs text-black/60">Photo (JPG, PNG or WebP, max 3 MB)</label>
        @if($dish->image_url)
            <div class="flex items-center gap-3 mb-2">
                <img src="{{ $dish->image_url }}" class="w-24 h-24 object-cover rounded-xl border border-line" alt="">
                <label class="text-xs flex items-center gap-2"><input type="checkbox" name="remove_image" value="1"> Remove photo</label>
            </div>
        @endif
        <input type="file" name="image" accept="image/*" class="w-full text-xs">
    </div>
    <div class="flex gap-3 pt-2">
        <button class="bg-brand text-white text-sm px-6 py-2 rounded-full">{{ $dish->exists ? 'Save changes' : 'Add dish' }}</button>
        <a href="{{ route('admin.dishes.index') }}" class="text-sm underline self-center">Cancel</a>
    </div>
</form>
@endsection
