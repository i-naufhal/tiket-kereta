@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <!-- KPI Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-bold uppercase text-slate-400">Total Pendapatan</div>
            <div class="text-2xl font-extrabold text-blue-700 mt-2">Rp {{ number_format($stats['pendapatan'], 0, ',', '.') }}</div>
            <div class="text-xs text-slate-500 mt-1">{{ $stats['pemesanan_lunas'] }} transaksi lunas</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-bold uppercase text-slate-400">Total Pemesanan</div>
            <div class="text-2xl font-extrabold text-slate-900 mt-2">{{ $stats['total_pemesanan'] }}</div>
            <div class="text-xs text-amber-600 font-semibold mt-1">{{ $stats['pemesanan_pending'] }} menunggu konfirmasi</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-bold uppercase text-slate-400">Armada Kereta</div>
            <div class="text-2xl font-extrabold text-slate-900 mt-2">{{ $stats['total_kereta'] }}</div>
            <div class="text-xs text-emerald-600 font-semibold mt-1">{{ $stats['jadwal_aktif'] }} jadwal aktif</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-bold uppercase text-slate-400">Pengguna Terdaftar</div>
            <div class="text-2xl font-extrabold text-slate-900 mt-2">{{ $stats['total_user'] }}</div>
            <div class="text-xs text-slate-500 mt-1">Akun penumpang aktif</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Revenue by Class Chart -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h2 class="font-bold text-slate-900 mb-1">Pendapatan per Kelas</h2>
            <p class="text-xs text-slate-500 mb-5">Berdasarkan pemesanan berstatus Lunas.</p>

            <div class="space-y-4">
                @foreach ($kelasChart as $row)
                    @php
                        $pct = $maxPendapatan > 0 ? round(($row['total'] / $maxPendapatan) * 100) : 0;
                        $barColor = match ($row['kelas']) {
                            'Eksekutif' => 'bg-indigo-600',
                            'Bisnis' => 'bg-amber-500',
                            default => 'bg-emerald-500',
                        };
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-bold text-slate-800">{{ $row['kelas'] }} ({{ $row['tiket'] }} tiket)</span>
                            <span class="font-semibold text-slate-600">Rp {{ number_format($row['total'], 0, ',', '.') }}</span>
                        </div>
                        <div class="w-full h-3 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full {{ $barColor }} transition-all" style="width: {{ max($pct, $row['total'] > 0 ? 4 : 0) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 pt-5 border-t border-slate-100 flex gap-2">
                <a href="{{ route('admin.kereta.create') }}" class="flex-1 text-center py-2 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition">+ Kereta</a>
                <a href="{{ route('admin.jadwal.create') }}" class="flex-1 text-center py-2 rounded-xl bg-blue-700 text-white text-xs font-bold hover:bg-blue-800 transition">+ Jadwal</a>
            </div>
        </div>

        <!-- Recent Bookings -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-bold text-slate-900">Pemesanan Terbaru</h2>
                <a href="{{ route('admin.pemesanan.index') }}" class="text-xs font-bold text-blue-700 hover:underline">Lihat Semua &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3">Booking</th>
                            <th class="px-5 py-3">Penumpang</th>
                            <th class="px-5 py-3">Rute</th>
                            <th class="px-5 py-3">Total</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentPemesanans as $order)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-3 font-mono text-xs font-bold text-blue-700">
                                    <a href="{{ route('admin.pemesanan.show', $order) }}" class="hover:underline">{{ $order->kode_booking }}</a>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="font-semibold text-slate-800">{{ $order->penumpang->nama_penumpang }}</div>
                                    <div class="text-[11px] text-slate-400">Kursi {{ $order->nomor_kursi_list }}</div>
                                </td>
                                <td class="px-5 py-3 text-xs text-slate-600">
                                    <div class="font-semibold text-slate-800">{{ $order->jadwal->kereta->nama_kereta }}</div>
                                    {{ $order->jadwal->stasiun_asal }} &rarr; {{ $order->jadwal->stasiun_tujuan }}
                                </td>
                                <td class="px-5 py-3 font-bold text-slate-900 text-xs">{{ $order->total_harga_format }}</td>
                                <td class="px-5 py-3">
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $order->status_badge_class }}">{{ $order->status }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-slate-400 text-sm">Belum ada pemesanan masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
