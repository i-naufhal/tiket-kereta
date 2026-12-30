<x-app-layout>
    <x-slot name="title">Pembayaran — {{ $pemesanan->kode_booking }}</x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('pemesanan.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-blue-700 mb-5">
            &larr; Kembali ke Tiket Saya
        </a>

        <x-flash />

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Method Selection -->
            <div class="lg:col-span-2">
                <form method="POST" action="{{ route('pembayaran.store', $pemesanan) }}" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6" x-data="{ metode: 'QRIS' }">
                    @csrf
                    <h1 class="text-xl font-extrabold text-slate-900 mb-1">Pilih Metode Pembayaran</h1>
                    <p class="text-sm text-slate-500 mb-6">Simulasi pembayaran instan — status pesanan otomatis berubah menjadi <strong>Lunas</strong>.</p>

                    <div class="space-y-3 mb-6">
                        @foreach ($metodeOptions as $key => $opt)
                            <label @click="metode = '{{ $key }}'"
                                   :class="metode === '{{ $key }}' ? 'border-blue-600 bg-blue-50/50 ring-1 ring-blue-600' : 'border-slate-200 hover:bg-slate-50'"
                                   class="flex items-start gap-3.5 p-4 rounded-2xl border cursor-pointer transition">
                                <input type="radio" name="metode" value="{{ $key }}" x-model="metode" class="mt-1 text-blue-700 focus:ring-blue-600">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-slate-900 text-sm">{{ $opt['label'] }}</span>
                                        @if ($opt['badge'])
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">{{ $opt['badge'] }}</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $opt['desc'] }}</div>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-extrabold text-sm shadow-sm transition">
                        Konfirmasi Pembayaran ({{ $pemesanan->total_harga_format }})
                    </button>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sticky top-24">
                    <div class="text-xs font-bold text-slate-400 uppercase mb-1">Kode Booking</div>
                    <div class="font-mono text-lg font-extrabold text-blue-700 mb-4">{{ $pemesanan->kode_booking }}</div>

                    <div class="space-y-2 text-sm border-y border-slate-100 py-4 mb-4">
                        <div class="font-bold text-slate-900">{{ $pemesanan->jadwal->kereta->nama_kereta }}</div>
                        <div class="text-xs text-slate-500">{{ $pemesanan->jadwal->stasiun_asal }} &rarr; {{ $pemesanan->jadwal->stasiun_tujuan }}</div>
                        <div class="text-xs text-slate-500">{{ $pemesanan->jadwal->tanggal_berangkat->translatedFormat('d M Y') }}, {{ $pemesanan->jadwal->jam_berangkat_format }}</div>
                        <div class="text-xs text-slate-600 pt-1">
                            Penumpang: <span class="font-semibold">{{ $pemesanan->penumpang->nama_penumpang }}</span><br>
                            Kursi: <span class="font-bold text-blue-700">{{ $pemesanan->nomor_kursi_list }}</span>
                        </div>
                    </div>

                    <div class="flex items-baseline justify-between">
                        <span class="text-sm font-bold text-slate-700">Total Tagihan</span>
                        <span class="text-xl font-extrabold text-slate-900">{{ $pemesanan->total_harga_format }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
