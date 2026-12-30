@extends('layouts.admin')

@section('title', 'Tambah Kereta')

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.kereta.store') }}" class="space-y-5">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Kereta</label>
                    <input type="text" name="kode_kereta" value="{{ old('kode_kereta') }}" placeholder="Contoh: KA-ARG01"
                           class="w-full rounded-xl border-slate-300 text-sm font-mono focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kelas *</label>
                    <select name="kelas" required class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        @foreach (['Eksekutif', 'Bisnis', 'Ekonomi'] as $k)
                            <option value="{{ $k }}" @selected(old('kelas') === $k)>{{ $k }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Kereta *</label>
                <input type="text" name="nama_kereta" value="{{ old('nama_kereta') }}" required placeholder="Contoh: Argo Wilis"
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kapasitas Kursi Default *</label>
                <input type="number" name="kapasitas_kursi" min="8" max="120" value="{{ old('kapasitas_kursi', 40) }}" required
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                <p class="text-[11px] text-slate-400 mt-1">Digunakan otomatis saat membuat jadwal baru (4 kursi per baris A-D).</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Fasilitas (pisahkan dengan koma)</label>
                <input type="text" name="fasilitas" value="{{ old('fasilitas') }}" placeholder="AC, Wi-Fi, Stop Kontak, Makan"
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold transition">Simpan Kereta</button>
                <a href="{{ route('admin.kereta.index') }}" class="px-6 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-semibold">Batal</a>
            </div>
        </form>
    </div>
@endsection
