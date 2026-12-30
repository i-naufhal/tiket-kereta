<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title.' — ' : '' }}{{ config('app.name', 'Tiket Kereta Ibra') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-900">
    <div class="min-h-screen flex flex-col">
        @include('layouts.navigation')

        @isset($header)
            <header class="bg-white border-b border-slate-200/80">
                <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main class="flex-1">
            {{ $slot }}
        </main>

        <footer class="bg-slate-900 text-slate-300 border-t border-slate-800 mt-16 print:hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <div class="flex items-center gap-2.5 text-white mb-3">
                            <x-application-logo class="h-9 w-9 text-amber-400" />
                            <div>
                                <div class="font-bold text-lg leading-tight">Tiket Kereta Ibra</div>
                                <div class="text-xs text-slate-400">Pemesanan Tiket Kereta Cepat &amp; Nyaman</div>
                            </div>
                        </div>
                        <p class="text-sm text-slate-400 leading-relaxed">
                            Solusi pemesanan tiket kereta api modern dengan pemilihan kursi real-time, pembayaran instan, dan e-tiket siap cetak.
                        </p>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-3">Navigasi</h4>
                        <ul class="space-y-2 text-sm">
                            <li><a href="{{ route('home') }}" class="hover:text-amber-400 transition">Beranda</a></li>
                            <li><a href="{{ route('jadwal.index') }}" class="hover:text-amber-400 transition">Cari Jadwal Kereta</a></li>
                            @auth
                                <li><a href="{{ route('pemesanan.index') }}" class="hover:text-amber-400 transition">Tiket Saya</a></li>
                                <li><a href="{{ route('penumpang.index') }}" class="hover:text-amber-400 transition">Data Penumpang</a></li>
                            @else
                                <li><a href="{{ route('login') }}" class="hover:text-amber-400 transition">Masuk</a></li>
                                <li><a href="{{ route('register') }}" class="hover:text-amber-400 transition">Daftar Akun</a></li>
                            @endauth
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-3">Metode Pembayaran</h4>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-3 py-1 rounded-lg bg-slate-800 border border-slate-700 text-xs font-medium text-slate-200">QRIS</span>
                            <span class="px-3 py-1 rounded-lg bg-slate-800 border border-slate-700 text-xs font-medium text-slate-200">VA BCA</span>
                            <span class="px-3 py-1 rounded-lg bg-slate-800 border border-slate-700 text-xs font-medium text-slate-200">VA Mandiri</span>
                            <span class="px-3 py-1 rounded-lg bg-slate-800 border border-slate-700 text-xs font-medium text-slate-200">DANA</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-4">&copy; {{ date('Y') }} Tiket Kereta Ibra. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    @stack('scripts')
</body>
</html>
