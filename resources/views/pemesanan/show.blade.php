<x-app-layout>
    <x-slot name="title">E-Tiket {{ $pemesanan->kode_booking }}</x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between gap-3 mb-5 print:hidden">
            <a href="{{ route('pemesanan.index') }}" class="text-sm font-semibold text-slate-600 hover:text-blue-700">&larr; Kembali ke Tiket Saya</a>
            <div class="flex gap-2">
                @if ($pemesanan->status === 'Pending')
                    <a href="{{ route('pembayaran.show', $pemesanan) }}" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-bold">
                        Bayar Sekarang
                    </a>
                @endif
                <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold flex items-center gap-1.5">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Cetak E-Tiket
                </button>
            </div>
        </div>

        <div class="print:hidden">
            <x-flash />
        </div>

        <!-- Boarding Pass Card -->
        <div class="bg-white rounded-3xl shadow-lg border border-slate-200 overflow-hidden print:shadow-none print:border-slate-400">
            <!-- Header -->
            <div class="bg-gradient-to-r from-slate-900 via-blue-900 to-blue-800 text-white px-6 sm:px-8 py-6 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <x-application-logo class="h-10 w-10 text-amber-400" />
                    <div>
                        <div class="text-xs uppercase tracking-widest text-blue-200 font-bold">E-Tiket / Boarding Pass</div>
                        <div class="text-xl font-extrabold">Tiket Kereta Ibra</div>
                    </div>
                </div>
                <div class="text-left sm:text-right">
                    <div class="text-[11px] text-blue-200 uppercase font-semibold">Kode Booking</div>
                    <div class="font-mono text-2xl font-extrabold text-amber-400 tracking-wider">{{ $pemesanan->kode_booking }}</div>
                </div>
            </div>

            <!-- Status Strip -->
            <div class="px-6 sm:px-8 py-3 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2 text-xs">
                <div class="flex items-center gap-2">
                    <span class="text-slate-500">Status Pembayaran:</span>
                    <span class="px-2.5 py-0.5 rounded-full font-bold border {{ $pemesanan->status_badge_class }}">{{ $pemesanan->status }}</span>
                </div>
                @if ($pemesanan->pembayaran)
                    <div class="text-slate-500">
                        Metode: <span class="font-bold text-slate-700">{{ $pemesanan->pembayaran->metode }}</span>
                        @if ($pemesanan->pembayaran->dibayar_pada)
                            &bull; {{ $pemesanan->pembayaran->dibayar_pada->translatedFormat('d M Y H:i') }}
                        @endif
                    </div>
                @endif
            </div>

            <!-- Journey -->
            <div class="p-6 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                    <div>
                        <div class="text-xs text-slate-500 uppercase font-semibold">Kereta Api</div>
                        <div class="text-xl font-extrabold text-slate-900">{{ $pemesanan->jadwal->kereta->nama_kereta }}</div>
                        <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $pemesanan->jadwal->kereta->kelas_badge_class }}">
                            {{ $pemesanan->jadwal->kereta->kelas }}
                        </span>
                    </div>
                    <div class="text-left sm:text-right">
                        <div class="text-xs text-slate-500 uppercase font-semibold">Tanggal Keberangkatan</div>
                        <div class="text-lg font-extrabold text-slate-900">{{ $pemesanan->jadwal->tanggal_berangkat->translatedFormat('l, d F Y') }}</div>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-4 bg-blue-50/60 border border-blue-100 rounded-2xl p-5 mb-6">
                    <div>
                        <div class="text-xs font-bold text-blue-700 uppercase">Berangkat</div>
                        <div class="text-3xl font-extrabold text-slate-900">{{ $pemesanan->jadwal->jam_berangkat_format }}</div>
                        <div class="text-sm font-semibold text-slate-700">{{ $pemesanan->jadwal->stasiun_asal }}</div>
                    </div>
                    <div class="flex-1 text-center px-3">
                        <div class="text-xs font-semibold text-slate-400 mb-1">{{ $pemesanan->jadwal->estimasi ?? 'Direct' }}</div>
                        <div class="h-0.5 bg-blue-300 relative">
                            <span class="absolute -top-1 left-0 h-2.5 w-2.5 rounded-full bg-blue-700"></span>
                            <span class="absolute -top-1 right-0 h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs font-bold text-amber-700 uppercase">Tiba</div>
                        <div class="text-3xl font-extrabold text-slate-900">{{ $pemesanan->jadwal->jam_tiba_format ?? '--:--' }}</div>
                        <div class="text-sm font-semibold text-slate-700">{{ $pemesanan->jadwal->stasiun_tujuan }}</div>
                    </div>
                </div>

                <!-- Passenger & Seat Info -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pb-6 mb-6 border-b-2 border-dashed border-slate-200">
                    <div class="col-span-2">
                        <div class="text-[11px] uppercase text-slate-400 font-bold">Nama Penumpang</div>
                        <div class="font-bold text-slate-900">{{ $pemesanan->penumpang->nama_penumpang }}</div>
                        <div class="text-xs text-slate-500 font-mono">NIK: {{ $pemesanan->penumpang->nik }}</div>
                    </div>
                    <div>
                        <div class="text-[11px] uppercase text-slate-400 font-bold">Nomor Kursi</div>
                        <div class="font-extrabold text-lg text-blue-700">{{ $pemesanan->nomor_kursi_list }}</div>
                        <div class="text-xs text-slate-500">{{ $pemesanan->jumlah_tiket }} Penumpang</div>
                    </div>
                    <div>
                        <div class="text-[11px] uppercase text-slate-400 font-bold">Total Harga</div>
                        <div class="font-extrabold text-lg text-slate-900">{{ $pemesanan->total_harga_format }}</div>
                        <div class="text-xs text-slate-500">{{ $pemesanan->status }}</div>
                    </div>
                </div>

                <!-- Styled Barcode -->
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="text-xs text-slate-500 space-y-1">
                        <div class="font-bold text-slate-700">Petunjuk Boarding:</div>
                        <div>1. Tunjukkan e-tiket ini dan KTP/identitas asli saat check-in di stasiun.</div>
                        <div>2. Hadir minimal 30 menit sebelum jadwal keberangkatan kereta.</div>
                    </div>
                    <div class="text-center shrink-0">
                        <div class="bg-white p-2 border border-slate-200 rounded-xl inline-block">
                            <svg width="160" height="48" viewBox="0 0 160 48" xmlns="http://www.w3.org/2000/svg">
                                @php
                                    $hash = md5($pemesanan->kode_booking);
                                    $x = 4;
                                @endphp
                                @for ($i = 0; $i < 32; $i++)
                                    @php
                                        $val = hexdec($hash[$i]);
                                        $w = ($val % 3) + 1;
                                        $draw = $val > 3;
                                    @endphp
                                    @if ($draw)
                                        <rect x="{{ $x }}" y="2" width="{{ $w }}" height="44" fill="#0f172a"/>
                                    @endif
                                    @php $x += $w + (($val % 2) + 1); @endphp
                                    @if ($x > 154) @break @endif
                                @endfor
                            </svg>
                        </div>
                        <div class="font-mono text-[11px] font-bold text-slate-600 mt-1">{{ $pemesanan->kode_booking }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
