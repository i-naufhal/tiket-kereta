@extends('layouts.admin')

@section('title', 'Tambah Jadwal Baru')

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.jadwal.store') }}" class="space-y-5">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Kereta *</label>
                    <select name="kereta_id" required class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        <option value="">-- Pilih Kereta --</option>
                        @foreach ($keretas as $k)
                            <option value="{{ $k->id }}" @selected(old('kereta_id') == $k->id)>{{ $k->nama_kereta }} ({{ $k->kelas }} - {{ $k->kapasitas_kursi }} kursi)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Status Jadwal *</label>
                    <select name="status" required class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        @foreach (['Aktif', 'Selesai', 'Dibatalkan'] as $st)
                            <option value="{{ $st }}" @selected(old('status', 'Aktif') === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Stasiun Asal *</label>
                    <input type="text" name="stasiun_asal" value="{{ old('stasiun_asal') }}" required placeholder="Contoh: Gambir (GMR)"
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Stasiun Tujuan *</label>
                    <input type="text" name="stasiun_tujuan" value="{{ old('stasiun_tujuan') }}" required placeholder="Contoh: Bandung (BD)"
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Berangkat *</label>
                    <input type="date" name="tanggal_berangkat" value="{{ old('tanggal_berangkat', now()->toDateString()) }}" required
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jam Berangkat *</label>
                    <input type="time" name="jam_berangkat" value="{{ old('jam_berangkat', '08:00') }}" required
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jam Tiba</label>
                    <input type="time" name="jam_tiba" value="{{ old('jam_tiba') }}"
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Estimasi Durasi</label>
                    <input type="text" name="estimasi" value="{{ old('estimasi') }}" placeholder="Contoh: 2j 45m"
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Harga Tiket (Rp) *</label>
                    <input type="number" name="harga" min="10000" step="1000" value="{{ old('harga', 150000) }}" required
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>
            </div>

            <p class="text-xs text-blue-700 bg-blue-50 border border-blue-100 rounded-xl px-4 py-2.5">
                Kursi gerbong (1A, 1B, 1C, 1D, ...) akan dibuat secara otomatis sesuai kapasitas default kereta.
            </p>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold transition">Simpan Jadwal</button>
                <a href="{{ route('admin.jadwal.index') }}" class="px-6 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-semibold">Batal</a>
            </div>
        </form>
    </div>
@endsection
