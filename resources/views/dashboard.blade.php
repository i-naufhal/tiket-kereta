<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Halo, {{ Auth::user()->name }}!</h1>
                <p class="text-sm text-slate-500 mt-0.5">Kelola perjalanan dan tiket kereta api Anda dari satu tempat.</p>
            </div>
            <a href="{{ route('jadwal.index') }}" class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 text-sm font-bold shadow-sm transition">
                + Pesan Tiket Baru
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <x-flash />

        <!-- KPI Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <div class="text-xs font-semibold text-slate-500 uppercase">Total Pesanan</div>
                <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $stats['total'] }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <div class="text-xs font-semibold text-slate-500 uppercase">Tiket Lunas</div>
                <div class="text-3xl font-extrabold text-emerald-600 mt-2">{{ $stats['lunas'] }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <div class="text-xs font-semibold text-slate-500 uppercase">Menunggu Bayar</div>
                <div class="text-3xl font-extrabold text-amber-600 mt-2">{{ $stats['pending'] }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <div class="text-xs font-semibold text-slate-500 uppercase">Penumpang Tersimpan</div>
                <div class="text-3xl font-extrabold text-blue-700 mt-2">{{ $stats['penumpang'] }}</div>
            </div>
        </div>

        <!-- Quick Search -->
        <div class="bg-gradient-to-r from-slate-900 to-blue-800 rounded-2xl p-6 text-white mb-8 shadow-sm">
            <h2 class="font-bold text-lg mb-4">Cari Jadwal Cepat</h2>
            <form action="{{ route('jadwal.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <input list="dash-asal" name="asal" placeholder="Stasiun asal" class="rounded-xl border-0 text-slate-900 text-sm focus:ring-2 focus:ring-amber-400">
                <datalist id="dash-asal">@foreach ($stasiunAsalList as $st)<option value="{{ $st }}">@endforeach</datalist>
                <input list="dash-tujuan" name="tujuan" placeholder="Stasiun tujuan" class="rounded-xl border-0 text-slate-900 text-sm focus:ring-2 focus:ring-amber-400">
                <datalist id="dash-tujuan">@foreach ($stasiunTujuanList as $st)<option value="{{ $st }}">@endforeach</datalist>
                <input type="date" name="tanggal" value="{{ now()->toDateString() }}" class="rounded-xl border-0 text-slate-900 text-sm focus:ring-2 focus:ring-amber-400">
                <button type="submit" class="rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-sm py-2.5 transition">Cari Kereta</button>
            </form>
        </div>

        <!-- Recent Bookings -->
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-bold text-slate-900">Pemesanan Terbaru</h2>
                <a href="{{ route('pemesanan.index') }}" class="text-sm font-semibold text-blue-700 hover:underline">Lihat Semua &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3">Kode Booking</th>
                            <th class="px-6 py-3">Kereta &amp; Rute</th>
                            <th class="px-6 py-3">Penumpang / Kursi</th>
                            <th class="px-6 py-3">Total</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($pemesanans as $order)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 font-mono font-bold text-blue-700">{{ $order->kode_booking }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-900">{{ $order->jadwal->kereta->nama_kereta }}</div>
                                    <div class="text-xs text-slate-500">{{ $order->jadwal->stasiun_asal }} &rarr; {{ $order->jadwal->stasiun_tujuan }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-slate-800">{{ $order->penumpang->nama_penumpang }}</div>
                                    <div class="text-xs text-slate-500">Kursi: {{ $order->nomor_kursi_list }}</div>
                                </td>
                                <td class="px-6 py-4 font-bold text-slate-900">{{ $order->total_harga_format }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $order->status_badge_class }}">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                    @if ($order->status === 'Pending')
                                        <a href="{{ route('pembayaran.show', $order) }}" class="text-xs font-bold text-amber-700 hover:underline">Bayar</a>
                                    @endif
                                    <a href="{{ route('pemesanan.show', $order) }}" class="text-xs font-bold text-blue-700 hover:underline">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-500">
                                    Belum ada riwayat pemesanan. <a href="{{ route('jadwal.index') }}" class="text-blue-700 font-semibold hover:underline">Pesan tiket pertama Anda!</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
