<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', "Lola's Tapsilogan")</title>
    @stack('head')
    {{-- Tailwind from CDN keeps setup simple. Switch to Vite later for production. --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: {
            brand: '#B5321F', brown: '#3E2A24', cream: '#FFF1EC', band: '#FDE8E0', line: '#F3D9CF'
        } } } }
    </script>
</head>
<body class="bg-cream text-brown antialiased">
@php $cartCount = \App\Support\Cart::count(); @endphp

<header class="bg-white shadow-sm sticky top-0 z-20">
    <div class="max-w-6xl mx-auto px-5 py-3 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="text-xl font-bold text-brand">Lola's Tapsilogan</a>
        <nav class="hidden md:flex items-center gap-6 text-sm">
            <a href="{{ route('home') }}" class="hover:text-brand">Home</a>
            <a href="{{ route('menu') }}" class="hover:text-brand">Menu</a>
            <a href="{{ route('catering.index') }}" class="hover:text-brand">Catering</a>
            <a href="{{ route('packages') }}" class="hover:text-brand">Packages</a>
            <a href="{{ route('track.form') }}" class="hover:text-brand">Track Order</a>
        </nav>
        <a href="{{ route('order.create') }}" class="bg-brand text-white text-sm px-4 py-2 rounded-full hover:opacity-90">
            Order Online @if($cartCount)<span class="ml-1 bg-white text-brand rounded-full px-2 text-xs">{{ $cartCount }}</span>@endif
        </a>
    </div>
</header>

@if(session('status'))
    <div class="bg-band text-brand text-sm text-center py-2">{{ session('status') }}</div>
@endif

<main>@yield('content')</main>

<footer class="bg-brown text-white mt-16">
    <div class="max-w-6xl mx-auto px-5 py-8">
        <p class="text-lg font-bold">Lola's Tapsilogan</p>
        <p class="text-white/70 text-sm mt-2">Pangasinan, Philippines<br>Open daily 6:00 AM – 10:00 PM</p>
        <p class="text-white/40 text-xs mt-4">© {{ date('Y') }} Lola's Tapsilogan. All rights reserved.</p>
        <a href="{{ url('/admin') }}" class="text-white/50 text-xs underline mt-2 inline-block">Staff / Admin login</a>
    </div>
</footer>
</body>
</html>
