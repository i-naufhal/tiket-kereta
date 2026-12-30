@extends('layouts.admin')

@section('title', 'Kelola Jadwal & Rute')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <form method="GET" action="{{ route('admin.jadwal.index') }}" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kereta / stasiun..."
                   class="rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
            <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                   class="rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
            <select name="status" class="rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                <option value="">Semua Status</option>
                @foreach (['Aktif', 'Selesai', 'Dibatalkan'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-semibold">Filter</button>
        </form>
        <a href="{{ route('admin.jadwal.create') }}" class="px-4 py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold shadow-sm transition">
            + Tambah Jadwal
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3">Kereta</th>
                        <th class="px-5 py-3">Rute</th>
                        <th class="px-5 py-3">Keberangkatan</th>
                        <th class="px-5 py-3">Harga</th>
                        <th class="px-5 py-3">Kursi</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($jadwals as $jadwal)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4">
                                <div class="font-bold text-slate-900">{{ $jadwal->kereta->nama_kereta }}</div>
                                <span class="text-[11px] font-semibold text-slate-500">{{ $jadwal->kereta->kelas }}</span>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-700">
                                {{ $jadwal->stasiun_asal }} &rarr; {{ $jadwal->stasiun_tujuan }}
                            </td>
                            <td class="px-5 py-4 text-xs">
                                <div class="font-semibold text-slate-900">{{ $jadwal->tanggal_berangkat->translatedFormat('d M Y') }}</div>
                                <div class="text-slate-500">{{ $jadwal->jam_berangkat_format }} - {{ $jadwal->jam_tiba_format ?? '--:--' }}</div>
                            </td>
                            <td class="px-5 py-4 font-bold text-blue-700 text-xs">{{ $jadwal->harga_format }}</td>
                            <td class="px-5 py-4 text-xs">
                                <span class="font-bold text-emerald-700">{{ $jadwal->kursi_tersedia_count }}</span> / {{ $jadwal->kursis_count }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $jadwal->status_badge_class }}">{{ $jadwal->status }}</span>
                            </td>
                            <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.jadwal.edit', $jadwal) }}" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-100">Edit</a>
                                <form method="POST" action="{{ route('admin.jadwal.destroy', $jadwal) }}" class="inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-200 text-xs font-semibold text-rose-700 hover:bg-rose-50">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-400">Belum ada jadwal kereta.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">{{ $jadwals->links() }}</div>
@endsection
