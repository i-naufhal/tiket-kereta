<x-app-layout>
    <x-slot name="title">Pesan Tiket Kereta Online</x-slot>

    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-blue-900 to-blue-800 text-white">
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                        <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="1"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#grid)"/>
            </svg>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-24 lg:pt-20 lg:pb-28">
            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-400/20 border border-amber-300/30 text-amber-200 text-xs font-semibold mb-5">
                    <span class="h-2 w-2 rounded-full bg-amber-400 animate-pulse"></span>
                    Pemesanan Real-Time &amp; Pilih Kursi Langsung
                </span>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight">
                    Jelajahi Indonesia dengan <span class="text-amber-400">Kereta Api</span> Nyaman.
                </h1>
                <p class="mt-5 text-base sm:text-lg text-blue-100 leading-relaxed max-w-2xl">
                    Cari jadwal lintas kota, pilih kursi favoritmu dari denah gerbong interaktif, bayar instan via QRIS atau Virtual Account, dan dapatkan e-tiket siap cetak dalam hitungan detik.
                </p>

                <div class="mt-8 flex flex-wrap gap-6 text-sm">
                    <div>
                        <div class="text-2xl font-extrabold text-amber-400">{{ $stats['kereta'] }}+</div>
                        <div class="text-blue-200">Armada Kereta</div>
                    </div>
                    <div class="w-px bg-blue-700"></div>
                    <div>
                        <div class="text-2xl font-extrabold text-amber-400">{{ $stats['rute'] }}+</div>
                        <div class="text-blue-200">Rute Populer</div>
                    </div>
                    <div class="w-px bg-blue-700"></div>
                    <div>
                        <div class="text-2xl font-extrabold text-amber-400">{{ $stats['jadwal'] }}</div>
                        <div class="text-blue-200">Jadwal Aktif</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Floating Search Card -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-14 relative z-10">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200/80 p-5 sm:p-7">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 flex items-center gap-2">
                <svg class="h-4 w-4 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Cari Tiket Kereta Api
            </h2>

            <form action="{{ route('jadwal.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Stasiun Asal</label>
                    <input list="list-asal" name="asal" placeholder="Contoh: Gambir"
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                    <datalist id="list-asal">
                        @foreach ($stasiunAsalList as $st)
                            <option value="{{ $st }}">
                        @endforeach
                    </datalist>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Stasiun Tujuan</label>
                    <input list="list-tujuan" name="tujuan" placeholder="Contoh: Bandung"
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                    <datalist id="list-tujuan">
                        @foreach ($stasiunTujuanList as $st)
                            <option value="{{ $st }}">
                        @endforeach
                    </datalist>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal Berangkat</label>
                    <input type="date" name="tanggal" value="{{ now()->toDateString() }}" min="{{ now()->toDateString() }}"
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kelas</label>
                    <select name="kelas" class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        <option value="">Semua Kelas</option>
                        <option value="Eksekutif">Eksekutif</option>
                        <option value="Bisnis">Bisnis</option>
                        <option value="Ekonomi">Ekonomi</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full h-[42px] rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-sm shadow-sm transition flex items-center justify-center gap-2">
                        Cari Jadwal
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- Popular Routes -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14">
        <div class="flex items-end justify-between mb-6">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-900">Rute Populer</h2>
                <p class="text-sm text-slate-500 mt-1">Pilihan rute favorit penumpang minggu ini.</p>
            </div>
            <a href="{{ route('jadwal.index') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-900">Lihat semua &rarr;</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($popularRoutes as $rute)
                <a href="{{ route('jadwal.index', ['asal' => $rute['asal'], 'tujuan' => $rute['tujuan']]) }}"
                   class="group bg-white rounded-2xl border border-slate-200 p-5 hover:border-blue-400 hover:shadow-md transition">
                    <div class="flex items-center justify-between text-xs text-slate-500 mb-3">
                        <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 font-semibold">{{ $rute['durasi'] }}</span>
                        <span class="group-hover:translate-x-1 transition text-blue-700 font-bold">&rarr;</span>
                    </div>
                    <div class="font-bold text-slate-900 text-sm">{{ $rute['asal'] }}</div>
                    <div class="text-xs text-slate-400 my-1">menuju</div>
                    <div class="font-bold text-slate-900 text-sm">{{ $rute['tujuan'] }}</div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-baseline justify-between">
                        <span class="text-xs text-slate-500">Mulai dari</span>
                        <span class="font-extrabold text-blue-700">{{ $rute['harga'] }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Featured Schedules -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14">
        <div class="flex items-end justify-between mb-6">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-900">Jadwal Keberangkatan Terdekat</h2>
                <p class="text-sm text-slate-500 mt-1">Pesan lebih awal untuk mendapatkan kursi terbaik.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse ($featuredJadwals as $jadwal)
                <div class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <div class="flex items-start justify-between gap-2 mb-3">
                            <div>
                                <div class="font-bold text-slate-900">{{ $jadwal->kereta->nama_kereta }}</div>
                                <div class="text-xs text-slate-500">{{ $jadwal->tanggal_berangkat->translatedFormat('d M Y') }}</div>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $jadwal->kereta->kelas_badge_class }}">
                                {{ $jadwal->kereta->kelas }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between gap-3 my-4 bg-slate-50 rounded-xl p-3">
                            <div>
                                <div class="text-lg font-extrabold text-slate-900">{{ $jadwal->jam_berangkat_format }}</div>
                                <div class="text-xs text-slate-600 font-medium truncate max-w-[110px]">{{ $jadwal->stasiun_asal }}</div>
                            </div>
                            <div class="flex-1 text-center">
                                <div class="text-[10px] font-semibold text-slate-400">{{ $jadwal->estimasi ?? 'Direct' }}</div>
                                <div class="h-0.5 bg-blue-200 relative my-1">
                                    <span class="absolute -top-1 left-0 h-2.5 w-2.5 rounded-full bg-blue-600"></span>
                                    <span class="absolute -top-1 right-0 h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-lg font-extrabold text-slate-900">{{ $jadwal->jam_tiba_format ?? '--:--' }}</div>
                                <div class="text-xs text-slate-600 font-medium truncate max-w-[110px]">{{ $jadwal->stasiun_tujuan }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <div class="text-lg font-extrabold text-blue-700">{{ $jadwal->harga_format }}</div>
                            <div class="text-xs {{ $jadwal->jumlah_kursi_tersedia > 5 ? 'text-emerald-600' : 'text-rose-600' }} font-medium">
                                Sisa {{ $jadwal->jumlah_kursi_tersedia }} kursi
                            </div>
                        </div>
                        <a href="{{ route('jadwal.show', $jadwal) }}" class="px-4 py-2 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold transition">
                            Pilih Kursi
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
                    Belum ada jadwal keberangkatan tersedia saat ini.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Why Us -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <div class="h-11 w-11 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center mb-4">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h3 class="font-bold text-slate-900 mb-1.5">Pilih Kursi Interaktif</h3>
                <p class="text-sm text-slate-500">Bebas pilih posisi kursi dekat jendela atau lorong secara real-time tanpa takut bentrok.</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <div class="h-11 w-11 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center mb-4">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="font-bold text-slate-900 mb-1.5">Pembayaran Instan</h3>
                <p class="text-sm text-slate-500">Mendukung QRIS, Virtual Account BCA, Mandiri, dan E-Wallet dengan konfirmasi otomatis.</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <div class="h-11 w-11 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-4">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                </div>
                <h3 class="font-bold text-slate-900 mb-1.5">E-Tiket Siap Cetak</h3>
                <p class="text-sm text-slate-500">Boarding pass digital lengkap dengan kode booking &amp; barcode siap ditunjukkan di stasiun.</p>
            </div>
        </div>
    </section>
</x-app-layout>
