@extends('layouts.app')

@section('title', "Track Your Order · Lola's Tapsilogan")

@section('content')
<section class="max-w-md mx-auto px-5 py-16">
    <h1 class="text-3xl font-extrabold">Track Your Order</h1>
    <p class="text-black/60 text-sm mt-1">Enter the reference from your receipt (like <b>#TAY-0012</b>) and the mobile number you ordered with.</p>

    <form method="POST" action="{{ route('track.lookup') }}" class="bg-white rounded-2xl p-6 mt-6 space-y-4">
        @csrf
        <div>
            <label class="text-xs text-black/60">Order reference</label>
            <input name="reference" value="{{ old('reference') }}" placeholder="#TAY-0012" class="w-full rounded-xl bg-cream px-3 py-2 text-sm">
        </div>
        <div>
            <label class="text-xs text-black/60">Mobile number</label>
            <input name="phone" value="{{ old('phone') }}" placeholder="0917 555 1234" class="w-full rounded-xl bg-cream px-3 py-2 text-sm">
        </div>
        @if($errors->any())<p class="text-xs text-brand">{{ $errors->first() }}</p>@endif
        <button class="w-full bg-brand text-white rounded-full py-3 font-semibold">Track My Order</button>
    </form>
</section>
@endsection
