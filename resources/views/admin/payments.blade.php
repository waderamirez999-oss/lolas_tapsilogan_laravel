@extends('admin.layout')

@section('title', 'GCash Payments')

@section('content')
<div class="grid lg:grid-cols-5 gap-4">
    <div class="lg:col-span-3 space-y-4">
        <div class="bg-white rounded-2xl border border-line p-5">
            <h2 class="font-bold">Payments to verify <span class="bg-brand text-white text-[10px] rounded-full px-2 ml-1">{{ $pending->count() }}</span></h2>
            <p class="text-xs text-black/50">Check the reference number in your GCash app (Transactions), then press Mark as paid.</p>

            @forelse($pending as $o)
                <div class="border border-line rounded-xl p-4 mt-3">
                    <div class="flex flex-wrap justify-between gap-2">
                        <div>
                            <p class="font-bold">{{ $o->reference }} · {{ $o->customer }}</p>
                            <p class="text-xs text-black/50">{{ $o->phone }} · {{ $o->email }}</p>
                        </div>
                        <p class="text-xl font-extrabold text-brand">₱{{ number_format($o->total, 2) }}</p>
                    </div>
                    <div class="bg-cream rounded-lg p-3 mt-3 text-sm flex flex-wrap items-center justify-between gap-2">
                        <span>GCash ref no.: <b class="tracking-wider">{{ $o->payment_ref }}</b></span>
                        @if($o->payment_proof)<a href="{{ route('admin.payments.proof', $o) }}" target="_blank" class="text-brand underline text-xs">View screenshot ↗</a>
                        @else<span class="text-xs text-black/40">No screenshot</span>@endif
                    </div>
                    <div class="flex gap-2 mt-3">
                        <form method="POST" action="{{ route('admin.payments.verify', $o) }}">@csrf
                            <button class="bg-brand text-white text-sm px-4 py-2 rounded-lg">Mark as paid</button>
                        </form>
                        <form method="POST" action="{{ route('admin.payments.reject', $o) }}" onsubmit="return confirm('Reject this payment? The customer will be emailed.')">@csrf
                            <button class="border border-line text-sm px-4 py-2 rounded-lg">Reject</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-sm text-black/50 mt-4">Nothing to verify right now. ✅</p>
            @endforelse
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="bg-white rounded-2xl border border-line p-5">
                <h3 class="font-bold text-sm">Waiting for GCash payment</h3>
                @forelse($waiting as $o)
                    <p class="text-xs mt-2">{{ $o->reference }} · {{ $o->customer }} · <b>₱{{ number_format($o->total) }}</b></p>
                @empty
                    <p class="text-xs text-black/50 mt-2">None.</p>
                @endforelse
            </div>
            <div class="bg-white rounded-2xl border border-line p-5">
                <h3 class="font-bold text-sm">Recently paid</h3>
                @forelse($recent as $o)
                    <p class="text-xs mt-2">{{ $o->reference }} · {{ $o->customer }} · <b>₱{{ number_format($o->total) }}</b></p>
                @empty
                    <p class="text-xs text-black/50 mt-2">None yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- GCash settings --}}
    <div class="lg:col-span-2">
        <form method="POST" action="{{ route('admin.payments.gcash') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-line p-5 space-y-3 lg:sticky lg:top-4">
            @csrf
            <h2 class="font-bold">Your GCash QR code</h2>
            <p class="text-xs text-black/50">In the GCash app open <b>QR</b> → <b>My QR</b> (or Receive Money), save the image, then upload it here. Customers will see it when they pay.</p>
            @if($qr)<img src="{{ asset('storage/' . $qr) }}" alt="Current QR" class="w-48 rounded-xl border border-line">@endif
            <div>
                <label class="text-xs text-black/60">QR image</label>
                <input type="file" name="qr" accept="image/*" class="w-full text-xs">
            </div>
            <div>
                <label class="text-xs text-black/60">Account name</label>
                <input name="gcash_name" value="{{ old('gcash_name', $gcashName) }}" class="w-full rounded-xl bg-cream px-3 py-2 text-sm" placeholder="Lola's Tapsilogan">
            </div>
            <div>
                <label class="text-xs text-black/60">GCash number</label>
                <input name="gcash_number" value="{{ old('gcash_number', $gcashNumber) }}" class="w-full rounded-xl bg-cream px-3 py-2 text-sm" placeholder="0917 000 0000">
            </div>
            @if($errors->any())<p class="text-xs text-brand">{{ $errors->first() }}</p>@endif
            <button class="w-full bg-brand text-white rounded-full py-2 text-sm font-semibold">Save</button>
        </form>
    </div>
</div>
@endsection
