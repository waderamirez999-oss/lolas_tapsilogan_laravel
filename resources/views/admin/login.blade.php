<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Staff Login · Lola's Tapsilogan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { colors: { brand: '#B5321F', brown: '#3E2A24', cream: '#FFF1EC', band: '#FDE8E0', line: '#F3D9CF' } } } }</script>
</head>
<body class="bg-cream text-brown min-h-screen flex items-center justify-center p-5">
    <form method="POST" action="{{ route('admin.login.post') }}" class="bg-white rounded-2xl p-8 w-full max-w-sm shadow-sm space-y-4">
        @csrf
        <div class="text-center">
            <p class="text-2xl font-extrabold text-brand">Lola's Tapsilogan</p>
            <p class="text-xs text-black/50">Staff / Admin login</p>
        </div>
        <div>
            <label class="text-xs text-black/60">Email</label>
            <input name="email" type="email" value="{{ old('email') }}" autofocus class="w-full rounded-xl bg-cream px-3 py-2 text-sm">
        </div>
        <div>
            <label class="text-xs text-black/60">Password</label>
            <input name="password" type="password" class="w-full rounded-xl bg-cream px-3 py-2 text-sm">
        </div>
        <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="remember" class="accent-[#B5321F]"> Keep me logged in</label>
        @if($errors->any())<p class="text-xs text-brand">{{ $errors->first() }}</p>@endif
        <button class="w-full bg-brand text-white rounded-full py-3 font-semibold">Log in</button>
        <a href="{{ route('home') }}" class="block text-center text-xs underline">← Back to website</a>
    </form>
</body>
</html>
