<x-app-layout>
    <x-slot name="title">Data Penumpang</x-slot>

    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Penumpang Tersimpan</h1>
            <p class="text-sm text-slate-500 mt-0.5">Simpan data penumpang agar pemesanan tiket berikutnya jauh lebih cepat.</p>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <x-flash />

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Add Form -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    <h2 class="font-bold text-slate-900 text-lg mb-4">Tambah Penumpang</h2>
                    <form method="POST" action="{{ route('penumpang.store') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="nama_penumpang" value="{{ old('nama_penumpang') }}" required placeholder="Sesuai KTP"
                                   class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">NIK (16 Digit)</label>
                            <input type="text" name="nik" maxlength="16" value="{{ old('nik') }}" required placeholder="3201xxxxxxxxxxxx"
                                   class="w-full rounded-xl border-slate-300 text-sm font-mono focus:border-blue-600 focus:ring-blue-600">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">No. Handphone</label>
                            <input type="text" name="no_hp" value="{{ old('no_hp') }}" required placeholder="0812xxxxxxxx"
                                   class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        </div>
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-bold text-sm transition">
                            Simpan Penumpang
                        </button>
                    </form>
                </div>
            </div>

            <!-- List -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-200">
                        <h2 class="font-bold text-slate-900">Daftar Penumpang ({{ $penumpangs->count() }})</h2>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @forelse ($penumpangs as $p)
                            <div class="p-5" x-data="{ editing: false }">
                                <div x-show="!editing" class="flex flex-wrap items-center justify-between gap-4">
                                    <div>
                                        <div class="font-bold text-slate-900">{{ $p->nama_penumpang }}</div>
                                        <div class="text-xs text-slate-500 font-mono mt-0.5">NIK: {{ $p->nik }}</div>
                                        <div class="text-xs text-slate-500">HP: {{ $p->no_hp }} &bull; {{ $p->pemesanans_count }} pemesanan</div>
                                    </div>
                                    <div class="flex gap-2">
                                        <button @click="editing = true" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">Edit</button>
                                        <form method="POST" action="{{ route('penumpang.destroy', $p) }}" onsubmit="return confirm('Hapus data penumpang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-200 text-xs font-semibold text-rose-700 hover:bg-rose-50">Hapus</button>
                                        </form>
                                    </div>
                                </div>

                                <form x-show="editing" method="POST" action="{{ route('penumpang.update', $p) }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="nama_penumpang" value="{{ $p->nama_penumpang }}" required class="rounded-xl border-slate-300 text-sm">
                                    <input type="text" name="nik" maxlength="16" value="{{ $p->nik }}" required class="rounded-xl border-slate-300 text-sm font-mono">
                                    <input type="text" name="no_hp" value="{{ $p->no_hp }}" required class="rounded-xl border-slate-300 text-sm">
                                    <div class="sm:col-span-3 flex gap-2">
                                        <button type="submit" class="px-4 py-1.5 rounded-lg bg-blue-700 text-white text-xs font-bold">Simpan</button>
                                        <button type="button" @click="editing = false" class="px-4 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">Batal</button>
                                    </div>
                                </form>
                            </div>
                        @empty
                            <div class="p-10 text-center text-sm text-slate-500">
                                Belum ada data penumpang tersimpan.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
