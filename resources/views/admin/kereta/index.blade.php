@extends('layouts.admin')

@section('title', 'Kelola Data Kereta')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <form method="GET" action="{{ route('admin.kereta.index') }}" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / kode kereta..."
                   class="rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
            <select name="kelas" class="rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                <option value="">Semua Kelas</option>
                @foreach (['Eksekutif', 'Bisnis', 'Ekonomi'] as $k)
                    <option value="{{ $k }}" @selected(request('kelas') === $k)>{{ $k }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-semibold">Filter</button>
        </form>
        <a href="{{ route('admin.kereta.create') }}" class="px-4 py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold shadow-sm transition">
            + Tambah Kereta
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3">Kode</th>
                        <th class="px-6 py-3">Nama Kereta</th>
                        <th class="px-6 py-3">Kelas</th>
                        <th class="px-6 py-3">Kapasitas</th>
                        <th class="px-6 py-3">Jadwal</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($keretas as $kereta)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 font-mono text-xs font-bold text-slate-600">{{ $kereta->kode_kereta ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-900">{{ $kereta->nama_kereta }}</div>
                                <div class="text-xs text-slate-400 truncate max-w-xs">{{ $kereta->fasilitas ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $kereta->kelas_badge_class }}">{{ $kereta->kelas }}</span>
                            </td>
                            <td class="px-6 py-4 font-semibold">{{ $kereta->kapasitas_kursi }} kursi</td>
                            <td class="px-6 py-4 text-slate-600">{{ $kereta->jadwals_count }} jadwal</td>
                            <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.kereta.edit', $kereta) }}" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-100">Edit</a>
                                <form method="POST" action="{{ route('admin.kereta.destroy', $kereta) }}" class="inline" onsubmit="return confirm('Hapus kereta ini beserta semua jadwal terkait?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-200 text-xs font-semibold text-rose-700 hover:bg-rose-50">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-400">Belum ada data kereta.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">{{ $keretas->links() }}</div>
@endsection
