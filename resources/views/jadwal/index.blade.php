<x-app-layout>
    <x-slot name="title">Cari Jadwal Kereta</x-slot>

    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Cari Jadwal Kereta Api</h1>
            <p class="text-sm text-slate-500 mt-0.5">Temukan jadwal terbaik sesuai rute, tanggal, dan kelas pilihan Anda.</p>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <x-flash />

        <!-- Filter Form -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 mb-7">
            <form method="GET" action="{{ route('jadwal.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Asal</label>
                    <input list="list-asal" name="asal" value="{{ request('asal') }}" placeholder="Semua stasiun"
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                    <datalist id="list-asal">
                        @foreach ($stasiunAsalList as $st)
                            <option value="{{ $st }}">
                        @endforeach
                    </datalist>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Tujuan</label>
                    <input list="list-tujuan" name="tujuan" value="{{ request('tujuan') }}" placeholder="Semua stasiun"
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                    <datalist id="list-tujuan">
                        @foreach ($stasiunTujuanList as $st)
                            <option value="{{ $st }}">
                        @endforeach
                    </datalist>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kelas</label>
                    <select name="kelas" class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        <option value="">Semua Kelas</option>
                        @foreach (['Eksekutif', 'Bisnis', 'Ekonomi'] as $k)
                            <option value="{{ $k }}" @selected(request('kelas') === $k)>{{ $k }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Urutkan</label>
                    <select name="urut" class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        <option value="harga_terendah" @selected(request('urut') === 'harga_terendah')>Harga Terendah</option>
                        <option value="harga_tertinggi" @selected(request('urut') === 'harga_tertinggi')>Harga Tertinggi</option>
                        <option value="jam_terawal" @selected(request('urut') === 'jam_terawal')>Berangkat Terawal</option>
                        <option value="jam_terakhir" @selected(request('urut') === 'jam_terakhir')>Berangkat Terakhir</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 h-[42px] rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold transition">
                        Filter
                    </button>
                    <a href="{{ route('jadwal.index') }}" class="h-[42px] px-3 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-100 text-sm font-medium flex items-center justify-center">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <div class="mb-4 text-sm text-slate-600">
            Menampilkan <span class="font-bold text-slate-900">{{ $jadwals->total() }}</span> jadwal kereta tersedia
        </div>

        <!-- Results -->
        <div class="space-y-4">
            @forelse ($jadwals as $jadwal)
                <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 hover:border-blue-300 hover:shadow-md transition">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                        <!-- Train Info -->
                        <div class="lg:w-1/4">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="font-extrabold text-slate-900 text-lg">{{ $jadwal->kereta->nama_kereta }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $jadwal->kereta->kelas_badge_class }}">
                                    {{ $jadwal->kereta->kelas }}
                                </span>
                                @if ($jadwal->kereta->kode_kereta)
                                    <span class="text-xs text-slate-400 font-mono">{{ $jadwal->kereta->kode_kereta }}</span>
                                @endif
                            </div>
                            <div class="text-xs text-slate-500 mt-2">
                                {{ $jadwal->tanggal_berangkat->translatedFormat('l, d M Y') }}
                            </div>
                        </div>

                        <!-- Timeline -->
                        <div class="flex-1 flex items-center gap-4">
                            <div class="min-w-[100px]">
                                <div class="text-2xl font-extrabold text-slate-900">{{ $jadwal->jam_berangkat_format }}</div>
                                <div class="text-xs font-semibold text-slate-600">{{ $jadwal->stasiun_asal }}</div>
                            </div>

                            <div class="flex-1 flex flex-col items-center">
                                <span class="text-xs font-semibold text-slate-400 mb-1">{{ $jadwal->estimasi ?? 'Langsung' }}</span>
                                <div class="w-full h-0.5 bg-slate-200 relative">
                                    <div class="absolute -top-1 left-0 h-2.5 w-2.5 rounded-full bg-blue-700"></div>
                                    <div class="absolute -top-1 right-0 h-2.5 w-2.5 rounded-full bg-amber-500"></div>
                                </div>
                            </div>

                            <div class="min-w-[100px] text-right">
                                <div class="text-2xl font-extrabold text-slate-900">{{ $jadwal->jam_tiba_format ?? '--:--' }}</div>
                                <div class="text-xs font-semibold text-slate-600">{{ $jadwal->stasiun_tujuan }}</div>
                            </div>
                        </div>

                        <!-- Price & CTA -->
                        <div class="lg:w-1/4 flex lg:flex-col items-center lg:items-end justify-between gap-2 pt-4 lg:pt-0 border-t lg:border-t-0 lg:border-l border-slate-100 lg:pl-6">
                            <div class="lg:text-right">
                                <div class="text-2xl font-extrabold text-blue-700">{{ $jadwal->harga_format }}<span class="text-xs font-medium text-slate-400"> /org</span></div>
                                <div class="text-xs font-semibold {{ $jadwal->jumlah_kursi_tersedia > 5 ? 'text-emerald-600' : ($jadwal->jumlah_kursi_tersedia > 0 ? 'text-amber-600' : 'text-rose-600') }}">
                                    @if ($jadwal->jumlah_kursi_tersedia > 0)
                                        Tersedia {{ $jadwal->jumlah_kursi_tersedia }} kursi
                                    @else
                                        Kursi Penuh
                                    @endif
                                </div>
                            </div>

                            <div class="flex gap-2">
                                <a href="{{ route('jadwal.show', $jadwal) }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition">
                                    Detail
                                </a>
                                @if ($jadwal->jumlah_kursi_tersedia > 0)
                                    <a href="{{ route('pemesanan.create', $jadwal) }}" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-bold shadow-sm transition">
                                        Pesan Sekarang
                                    </a>
                                @else
                                    <span class="px-4 py-2 rounded-xl bg-slate-200 text-slate-500 text-xs font-bold cursor-not-allowed">Habis</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
                    <div class="text-4xl mb-3">🚆</div>
                    <h3 class="text-lg font-bold text-slate-900">Jadwal tidak ditemukan</h3>
                    <p class="text-sm text-slate-500 mt-1">Coba ubah stasiun asal, tujuan, atau tanggal keberangkatan Anda.</p>
                    <a href="{{ route('jadwal.index') }}" class="inline-block mt-4 px-5 py-2 rounded-xl bg-blue-700 text-white text-sm font-semibold">Reset Pencarian</a>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $jadwals->links() }}
        </div>
    </div>
</x-app-layout>
