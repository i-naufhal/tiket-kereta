@extends('layouts.admin')

@section('title', 'Kelola Pemesanan')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <form method="GET" action="{{ route('admin.pemesanan.index') }}" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode booking / nama / NIK..."
                   class="w-64 rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
            <select name="status" class="rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                <option value="">Semua Status</option>
                @foreach (['Pending', 'Lunas', 'Dibatalkan'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-semibold">Filter</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3">Kode Booking</th>
                        <th class="px-5 py-3">Penumpang</th>
                        <th class="px-5 py-3">Kereta &amp; Rute</th>
                        <th class="px-5 py-3">Kursi</th>
                        <th class="px-5 py-3">Total</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($pemesanans as $order)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4 font-mono text-xs font-bold text-blue-700">{{ $order->kode_booking }}</td>
                            <td class="px-5 py-4">
                                <div class="font-bold text-slate-900">{{ $order->penumpang->nama_penumpang }}</div>
                                <div class="text-[11px] text-slate-400 font-mono">{{ $order->penumpang->nik }}</div>
                            </td>
                            <td class="px-5 py-4 text-xs">
                                <div class="font-semibold text-slate-800">{{ $order->jadwal->kereta->nama_kereta }}</div>
                                <div class="text-slate-500">{{ $order->jadwal->stasiun_asal }} &rarr; {{ $order->jadwal->stasiun_tujuan }}</div>
                            </td>
                            <td class="px-5 py-4 text-xs font-bold text-slate-700">{{ $order->nomor_kursi_list }}</td>
                            <td class="px-5 py-4 font-bold text-slate-900 text-xs">{{ $order->total_harga_format }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $order->status_badge_class }}">{{ $order->status }}</span>
                            </td>
                            <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.pemesanan.show', $order) }}" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-100">Detail</a>
                                @if ($order->status === 'Pending')
                                    <form method="POST" action="{{ route('admin.pemesanan.konfirmasi', $order) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700">Lunas</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-400">Belum ada data pemesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">{{ $pemesanans->links() }}</div>
@endsection
