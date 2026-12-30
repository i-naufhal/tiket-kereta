@extends('layouts.admin')

@section('title', 'Edit Jadwal')

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.jadwal.update', $jadwal) }}" class="space-y-5">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Kereta *</label>
                    <select name="kereta_id" required class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        @foreach ($keretas as $k)
                            <option value="{{ $k->id }}" @selected(old('kereta_id', $jadwal->kereta_id) == $k->id)>{{ $k->nama_kereta }} ({{ $k->kelas }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Status Jadwal *</label>
                    <select name="status" required class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        @foreach (['Aktif', 'Selesai', 'Dibatalkan'] as $st)
                            <option value="{{ $st }}" @selected(old('status', $jadwal->status) === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Stasiun Asal *</label>
                    <input type="text" name="stasiun_asal" value="{{ old('stasiun_asal', $jadwal->stasiun_asal) }}" required
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Stasiun Tujuan *</label>
                    <input type="text" name="stasiun_tujuan" value="{{ old('stasiun_tujuan', $jadwal->stasiun_tujuan) }}" required
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Berangkat *</label>
                    <input type="date" name="tanggal_berangkat" value="{{ old('tanggal_berangkat', $jadwal->tanggal_berangkat->toDateString()) }}" required
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jam Berangkat *</label>
                    <input type="time" name="jam_berangkat" value="{{ old('jam_berangkat', $jadwal->jam_berangkat_format) }}" required
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jam Tiba</label>
                    <input type="time" name="jam_tiba" value="{{ old('jam_tiba', $jadwal->jam_tiba_format) }}"
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Estimasi Durasi</label>
                    <input type="text" name="estimasi" value="{{ old('estimasi', $jadwal->estimasi) }}"
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Harga Tiket (Rp) *</label>
                    <input type="number" name="harga" min="10000" step="1000" value="{{ old('harga', $jadwal->harga) }}" required
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold transition">Simpan Perubahan</button>
                <a href="{{ route('admin.jadwal.index') }}" class="px-6 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-semibold">Batal</a>
            </div>
        </form>
    </div>
@endsection
