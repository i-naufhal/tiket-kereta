<x-app-layout>
    <x-slot name="title">Detail Jadwal — {{ $jadwal->kereta->nama_kereta }}</x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('jadwal.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-blue-700 mb-5">
            &larr; Kembali ke Daftar Jadwal
        </a>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-slate-900 to-blue-800 text-white p-6 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2.5 mb-2">
                            <span class="px-3 py-0.5 rounded-full text-xs font-bold bg-amber-400 text-slate-950">
                                {{ $jadwal->kereta->kelas }}
                            </span>
                            @if ($jadwal->kereta->kode_kereta)
                                <span class="text-xs font-mono text-blue-200">{{ $jadwal->kereta->kode_kereta }}</span>
                            @endif
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold">{{ $jadwal->kereta->nama_kereta }}</h1>
                        <p class="text-sm text-blue-200 mt-1">{{ $jadwal->tanggal_berangkat->translatedFormat('l, d F Y') }}</p>
                    </div>
                    <div class="text-left sm:text-right">
                        <div class="text-xs text-blue-200">Harga per penumpang</div>
                        <div class="text-3xl font-extrabold text-amber-400">{{ $jadwal->harga_format }}</div>
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                <!-- Route Summary -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-slate-50 rounded-2xl p-5 mb-6">
                    <div>
                        <div class="text-xs text-slate-500 uppercase font-semibold">Berangkat</div>
                        <div class="text-3xl font-extrabold text-slate-900">{{ $jadwal->jam_berangkat_format }}</div>
                        <div class="font-semibold text-slate-700">{{ $jadwal->stasiun_asal }}</div>
                    </div>
                    <div class="flex-1 text-center px-4">
                        <div class="text-xs font-bold text-blue-700">{{ $jadwal->estimasi ?? 'Perjalanan Langsung' }}</div>
                        <div class="h-1 rounded-full bg-blue-200 my-2 relative">
                            <div class="absolute -top-1 left-0 h-3 w-3 rounded-full bg-blue-700"></div>
                            <div class="absolute -top-1 right-0 h-3 w-3 rounded-full bg-amber-500"></div>
                        </div>
                    </div>
                    <div class="sm:text-right">
                        <div class="text-xs text-slate-500 uppercase font-semibold">Tiba</div>
                        <div class="text-3xl font-extrabold text-slate-900">{{ $jadwal->jam_tiba_format ?? '--:--' }}</div>
                        <div class="font-semibold text-slate-700">{{ $jadwal->stasiun_tujuan }}</div>
                    </div>
                </div>

                <!-- Facilities -->
                <div class="mb-6">
                    <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-3">Fasilitas Kereta</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($jadwal->kereta->fasilitas_list as $fas)
                            <span class="px-3 py-1.5 rounded-xl bg-blue-50 text-blue-800 text-xs font-semibold border border-blue-100">
                                &#10003; {{ $fas }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <!-- Seat Availability Preview -->
                <div class="mb-8">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Ketersediaan Kursi</h2>
                        <div class="text-sm font-semibold text-slate-600">
                            <span class="text-emerald-600">{{ $kursiTersedia }}</span> / {{ $totalKursi }} kursi tersedia
                        </div>
                    </div>

                    <div class="flex items-center gap-5 text-xs text-slate-600 mb-3">
                        <span class="flex items-center gap-1.5"><span class="h-3.5 w-3.5 rounded bg-emerald-100 border border-emerald-400"></span> Tersedia</span>
                        <span class="flex items-center gap-1.5"><span class="h-3.5 w-3.5 rounded bg-slate-200 border border-slate-300"></span> Terisi</span>
                    </div>

                    <div class="grid grid-cols-4 sm:grid-cols-8 gap-2 bg-slate-50 p-4 rounded-2xl border border-slate-200">
                        @foreach ($jadwal->kursis as $kursi)
                            <div class="py-2 rounded-lg text-center text-xs font-bold border {{ $kursi->is_booked ? 'bg-slate-200 border-slate-300 text-slate-400 line-through' : 'bg-emerald-50 border-emerald-300 text-emerald-800' }}">
                                {{ $kursi->nomor_kursi }}
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-5 border-t border-slate-200">
                    <p class="text-sm text-slate-500">
                        @guest
                            Anda akan diminta masuk/daftar sebelum memilih kursi &amp; memesan tiket.
                        @else
                            Klik tombol di samping untuk memilih kursi &amp; mengisi data penumpang.
                        @endguest
                    </p>
                    @if ($kursiTersedia > 0 && $jadwal->status === 'Aktif')
                        <a href="{{ route('pemesanan.create', $jadwal) }}" class="w-full sm:w-auto px-8 py-3 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-extrabold text-sm shadow-sm text-center transition">
                            Lanjut Pilih Kursi &rarr;
                        </a>
                    @else
                        <span class="px-6 py-3 rounded-xl bg-slate-200 text-slate-500 font-bold text-sm">Kursi Tidak Tersedia</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
