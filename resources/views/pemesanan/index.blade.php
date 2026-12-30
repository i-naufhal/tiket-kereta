<x-app-layout>
    <x-slot name="title">Tiket Saya</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Tiket &amp; Riwayat Pemesanan</h1>
                <p class="text-sm text-slate-500 mt-0.5">Pantau status pembayaran dan buka e-tiket boarding pass Anda.</p>
            </div>
            <a href="{{ route('jadwal.index') }}" class="px-4 py-2 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold transition">
                + Pesan Lagi
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <x-flash />

        <!-- Status Filter Tabs -->
        <div class="flex flex-wrap gap-2 mb-6">
            @foreach (['' => 'Semua', 'Pending' => 'Menunggu Bayar', 'Lunas' => 'Lunas', 'Dibatalkan' => 'Dibatalkan'] as $val => $label)
                <a href="{{ route('pemesanan.index', $val ? ['status' => $val] : []) }}"
                   class="px-4 py-2 rounded-xl text-xs font-bold border transition {{ request('status', '') === $val ? 'bg-blue-700 text-white border-blue-700' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="space-y-4">
            @forelse ($pemesanans as $order)
                <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm hover:shadow-md transition">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="font-mono text-sm font-extrabold text-blue-700">{{ $order->kode_booking }}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $order->status_badge_class }}">{{ $order->status }}</span>
                            </div>
                            <div class="font-extrabold text-slate-900 text-lg">{{ $order->jadwal->kereta->nama_kereta }} <span class="text-xs font-semibold text-slate-500">({{ $order->jadwal->kereta->kelas }})</span></div>
                            <div class="text-sm text-slate-600">
                                {{ $order->jadwal->stasiun_asal }} &rarr; {{ $order->jadwal->stasiun_tujuan }}
                                <span class="text-slate-400 mx-1">&bull;</span>
                                {{ $order->jadwal->tanggal_berangkat->translatedFormat('d M Y') }}, {{ $order->jadwal->jam_berangkat_format }}
                            </div>
                            <div class="text-xs text-slate-500">
                                Penumpang: <span class="font-semibold text-slate-700">{{ $order->penumpang->nama_penumpang }}</span>
                                <span class="mx-1">&bull;</span>
                                Kursi: <span class="font-bold text-slate-800">{{ $order->nomor_kursi_list }}</span>
                                ({{ $order->jumlah_tiket }} tiket)
                            </div>
                        </div>

                        <div class="flex md:flex-col items-center md:items-end justify-between gap-3 pt-4 md:pt-0 border-t md:border-t-0 border-slate-100">
                            <div class="text-xl font-extrabold text-slate-900">{{ $order->total_harga_format }}</div>
                            <div class="flex flex-wrap gap-2">
                                @if ($order->status === 'Pending')
                                    <a href="{{ route('pembayaran.show', $order) }}" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-bold transition">
                                        Bayar Sekarang
                                    </a>
                                    <form method="POST" action="{{ route('pemesanan.cancel', $order) }}" onsubmit="return confirm('Batalkan pesanan ini? Kursi akan dilepas kembali.')">
                                        @csrf
                                        <button type="submit" class="px-3.5 py-2 rounded-xl border border-rose-200 text-rose-700 hover:bg-rose-50 text-xs font-bold transition">
                                            Batalkan
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('pemesanan.show', $order) }}" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                                    {{ $order->status === 'Lunas' ? 'Lihat E-Tiket' : 'Detail' }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
                    <div class="text-4xl mb-3">🎫</div>
                    <h3 class="font-bold text-slate-900 text-lg">Belum ada pemesanan</h3>
                    <p class="text-sm text-slate-500 mt-1">Cari jadwal kereta api dan pesan tiket perjalanan pertama Anda.</p>
                    <a href="{{ route('jadwal.index') }}" class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-blue-700 text-white text-sm font-bold">Cari Jadwal</a>
                </div>
            @endforelse
        </div>

        <div class="mt-8">{{ $pemesanans->links() }}</div>
    </div>
</x-app-layout>
