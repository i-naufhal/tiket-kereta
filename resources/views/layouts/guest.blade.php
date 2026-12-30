<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Tiket Kereta Ibra') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-slate-900 antialiased bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 min-h-screen flex flex-col justify-center items-center p-4">
    <div class="mb-6 text-center">
        <a href="{{ route('home') }}" class="inline-flex flex-col items-center gap-2 group">
            <x-application-logo class="w-14 h-14 text-amber-400 group-hover:scale-105 transition" />
            <span class="text-white font-extrabold text-xl tracking-tight">Tiket Kereta Ibra</span>
            <span class="text-blue-200 text-xs">Pesan tiket kereta cepat, aman &amp; nyaman</span>
        </a>
    </div>

    <div class="w-full sm:max-w-md px-7 py-6 bg-white shadow-2xl overflow-hidden rounded-2xl border border-slate-100">
        {{ $slot }}
    </div>

    <a href="{{ route('home') }}" class="mt-6 text-xs text-blue-200/80 hover:text-white transition">
        &larr; Kembali ke Beranda
    </a>
</body>
</html>
