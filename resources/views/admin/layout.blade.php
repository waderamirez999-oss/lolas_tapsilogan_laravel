<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') · Lola's Tapsilogan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: {
            brand: '#B5321F', brown: '#3E2A24', cream: '#FFF1EC', band: '#FDE8E0', line: '#F3D9CF'
        } } } }
    </script>
    @stack('head')
</head>
<body class="bg-cream text-brown antialiased">
@php
    $active = \App\Models\Order::where('status', '<', 3)->count();
    $verifying = \App\Models\Order::where('payment_status', 'verifying')->count();
    $nav = [
        ['admin.dashboard', 'Dashboard', '📊', null],
        ['admin.kitchen', 'Kitchen Queue', '🍳', $active ?: null],
        ['admin.payments', 'GCash Payments', '💳', $verifying ?: null],
        ['admin.catering', 'Catering & Events', '🎉', null],
        ['admin.dishes.index', 'Menu Items', '🍽', null],
    ];
@endphp
<div class="md:flex min-h-screen">
    {{-- Sidebar --}}
    <aside class="md:w-60 bg-white border-r border-line p-4 md:min-h-screen md:sticky md:top-0 md:h-screen flex md:flex-col gap-3 overflow-x-auto">
        <div class="hidden md:block mb-2">
            <p class="text-lg font-extrabold text-brand">Lola's Tapsilogan</p>
            <p class="text-[11px] text-black/50">Admin Console</p>
        </div>
        <a href="{{ route('menu') }}" class="hidden md:block text-center bg-brand text-white rounded-full py-2 text-sm">＋ New Order (website)</a>
        <nav class="flex md:flex-col gap-1 md:mt-3">
            @foreach($nav as [$route, $label, $icon, $badge])
                <a href="{{ route($route) }}"
                   class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm whitespace-nowrap {{ request()->routeIs($route, str_replace('.index', '.*', $route)) ? 'bg-band text-brand font-bold' : 'hover:bg-cream' }}">
                    <span>{{ $icon }}</span><span class="flex-1">{{ $label }}</span>
                    @if($badge)<span class="bg-brand text-white text-[10px] rounded-full px-2">{{ $badge }}</span>@endif
                </a>
            @endforeach
        </nav>
        <div class="md:mt-auto flex md:flex-col gap-2 items-center md:items-stretch">
            <div class="hidden md:flex items-center gap-2 bg-band rounded-xl p-3 text-xs font-bold"><span class="text-green-600">●</span> Kitchen Open</div>
            <a href="{{ route('home') }}" class="text-xs text-center underline whitespace-nowrap">← Back to website</a>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf
                <button class="w-full text-xs text-brand underline whitespace-nowrap">Log out</button>
            </form>
        </div>
    </aside>

    <div class="flex-1 min-w-0">
        <header class="bg-white px-5 py-3 flex items-center justify-between border-b border-line">
            <h1 class="font-bold text-lg">@yield('title', 'Admin')</h1>
            <div class="flex items-center gap-3 text-sm">
                <span class="hidden sm:inline text-black/50">{{ now()->format('D, M j · g:i A') }}</span>
                <span class="w-8 h-8 rounded-full bg-brown text-white flex items-center justify-center text-xs">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <form method="POST" action="{{ route('admin.logout') }}">@csrf
                    <button class="border border-brand text-brand rounded-full px-4 py-1 text-xs font-semibold hover:bg-brand hover:text-white">Log out</button>
                </form>
            </div>
        </header>
        @if(session('status'))<div class="bg-band text-brand text-sm text-center py-2">{{ session('status') }}</div>@endif
        <main class="p-5">@yield('content')</main>
    </div>
</div>
</body>
</html>
