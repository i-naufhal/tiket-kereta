<x-app-layout>
    <x-slot name="title">Pilih Kursi &amp; Pesan Tiket</x-slot>

    @php
        $seatRows = $jadwal->kursis->chunk(4);
        $hasSaved = $penumpangs->isNotEmpty();
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
         x-data="{
            selectedIds: [],
            selectedLabels: [],
            harga: {{ $jadwal->harga }},
            mode: '{{ $hasSaved ? 'tersimpan' : 'baru' }}',
            toggleSeat(id, label, booked) {
                if (booked) return;
                const idx = this.selectedIds.indexOf(id);
                if (idx > -1) {
                    this.selectedIds.splice(idx, 1);
                    this.selectedLabels.splice(idx, 1);
                } else {
                    if (this.selectedIds.length >= 6) {
                        alert('Maksimal 6 kursi per pemesanan.');
                        return;
                    }
                    this.selectedIds.push(id);
                    this.selectedLabels.push(label);
                }
            },
            formatRp(num) {
                return 'Rp ' + num.toLocaleString('id-ID');
            }
         }">

        <a href="{{ route('jadwal.show', $jadwal) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-blue-700 mb-5">
            &larr; Kembali ke Detail Jadwal
        </a>

        <x-flash />

        <form method="POST" action="{{ route('pemesanan.store', $jadwal) }}" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @csrf

            <!-- Left Column: Seat Map + Passenger Form -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Interactive Seat Map -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                        <div>
                            <h2 class="text-lg font-extrabold text-slate-900">1. Pilih Kursi Kereta</h2>
                            <p class="text-xs text-slate-500">Klik kursi yang tersedia (maksimal 6 kursi per transaksi).</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-4 text-xs text-slate-600">
                            <span class="flex items-center gap-1.5"><span class="h-4 w-4 rounded bg-emerald-50 border border-emerald-400"></span> Tersedia</span>
                            <span class="flex items-center gap-1.5"><span class="h-4 w-4 rounded bg-blue-700"></span> Dipilih</span>
                            <span class="flex items-center gap-1.5"><span class="h-4 w-4 rounded bg-slate-200 border border-slate-300"></span> Terisi</span>
                        </div>
                    </div>

                    <div class="bg-slate-50 rounded-2xl border border-slate-200 p-5 overflow-x-auto">
                        <div class="min-w-[300px] max-w-md mx-auto">
                            <!-- Locomotive Header -->
                            <div class="text-center text-[11px] font-bold uppercase tracking-widest text-slate-400 pb-3 mb-4 border-b-2 border-dashed border-slate-300">
                                &#9650; Depan Gerbong / Arah Laju Kereta &#9650;
                            </div>

                            <div class="grid grid-cols-5 gap-2 text-center text-[11px] font-bold text-slate-400 mb-2">
                                <div>A</div><div>B</div><div></div><div>C</div><div>D</div>
                            </div>

                            <div class="space-y-2.5">
                                @foreach ($seatRows as $row)
                                    @php $seats = $row->values(); @endphp
                                    <div class="grid grid-cols-5 gap-2 items-center">
                                        @foreach ([0, 1] as $i)
                                            @if (isset($seats[$i]))
                                                @php $s = $seats[$i]; @endphp
                                                <button type="button"
                                                        @click="toggleSeat({{ $s->id }}, '{{ $s->nomor_kursi }}', {{ $s->is_booked ? 'true' : 'false' }})"
                                                        @disabled($s->is_booked)
                                                        :class="selectedIds.includes({{ $s->id }})
                                                            ? 'bg-blue-700 text-white border-blue-800 shadow scale-[1.03]'
                                                            : '{{ $s->is_booked ? 'bg-slate-200 text-slate-400 border-slate-300 cursor-not-allowed line-through' : 'bg-emerald-50 text-emerald-800 border-emerald-300 hover:bg-emerald-100' }}'"
                                                        class="h-11 rounded-xl border text-xs font-extrabold transition">
                                                    {{ $s->nomor_kursi }}
                                                </button>
                                            @else
                                                <div></div>
                                            @endif
                                        @endforeach

                                        <div class="text-center text-[10px] font-bold text-slate-300 select-none">||</div>

                                        @foreach ([2, 3] as $i)
                                            @if (isset($seats[$i]))
                                                @php $s = $seats[$i]; @endphp
                                                <button type="button"
                                                        @click="toggleSeat({{ $s->id }}, '{{ $s->nomor_kursi }}', {{ $s->is_booked ? 'true' : 'false' }})"
                                                        @disabled($s->is_booked)
                                                        :class="selectedIds.includes({{ $s->id }})
                                                            ? 'bg-blue-700 text-white border-blue-800 shadow scale-[1.03]'
                                                            : '{{ $s->is_booked ? 'bg-slate-200 text-slate-400 border-slate-300 cursor-not-allowed line-through' : 'bg-emerald-50 text-emerald-800 border-emerald-300 hover:bg-emerald-100' }}'"
                                                        class="h-11 rounded-xl border text-xs font-extrabold transition">
                                                    {{ $s->nomor_kursi }}
                                                </button>
                                            @else
                                                <div></div>
                                            @endif
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Hidden inputs for selected seats -->
                    <template x-for="id in selectedIds" :key="id">
                        <input type="hidden" name="kursi_ids[]" :value="id">
                    </template>
                </div>

                <!-- Passenger Details -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    <h2 class="text-lg font-extrabold text-slate-900 mb-1">2. Data Pemesan / Penumpang</h2>
                    <p class="text-xs text-slate-500 mb-4">Pilih penumpang tersimpan atau masukkan identitas baru (NIK 16 digit).</p>

                    <input type="hidden" name="mode_penumpang" :value="mode">

                    @if ($hasSaved)
                        <div class="inline-flex rounded-xl bg-slate-100 p-1 mb-5">
                            <button type="button" @click="mode = 'tersimpan'" :class="mode === 'tersimpan' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600'" class="px-4 py-2 rounded-lg text-xs font-bold transition">
                                Penumpang Tersimpan
                            </button>
                            <button type="button" @click="mode = 'baru'" :class="mode === 'baru' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600'" class="px-4 py-2 rounded-lg text-xs font-bold transition">
                                Input Baru
                            </button>
                        </div>

                        <div x-show="mode === 'tersimpan'" class="space-y-3">
                            <label class="block text-xs font-semibold text-slate-700">Pilih Penumpang</label>
                            <select name="penumpang_id" class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                                @foreach ($penumpangs as $p)
                                    <option value="{{ $p->id }}">{{ $p->nama_penumpang }} — NIK: {{ $p->nik }} ({{ $p->no_hp }})</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div x-show="mode === 'baru'" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap (sesuai KTP)</label>
                            <input type="text" name="nama_penumpang" value="{{ old('nama_penumpang', Auth::user()->name) }}" placeholder="Nama lengkap penumpang"
                                   class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">NIK (16 digit)</label>
                            <input type="text" name="nik" maxlength="16" value="{{ old('nik') }}" placeholder="3201xxxxxxxxxxxx"
                                   class="w-full rounded-xl border-slate-300 text-sm font-mono focus:border-blue-600 focus:ring-blue-600">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">No. Handphone</label>
                            <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="0812xxxxxxxx"
                                   class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sticky Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sticky top-24">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4">Ringkasan Pesanan</h3>

                    <div class="bg-slate-50 rounded-xl p-4 mb-4">
                        <div class="flex items-center justify-between mb-1">
                            <span class="font-extrabold text-slate-900">{{ $jadwal->kereta->nama_kereta }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold border {{ $jadwal->kereta->kelas_badge_class }}">{{ $jadwal->kereta->kelas }}</span>
                        </div>
                        <div class="text-xs text-slate-500 mb-3">{{ $jadwal->tanggal_berangkat->translatedFormat('d M Y') }}</div>
                        <div class="flex items-center justify-between text-sm">
                            <div>
                                <div class="font-bold">{{ $jadwal->jam_berangkat_format }}</div>
                                <div class="text-xs text-slate-500">{{ $jadwal->stasiun_asal }}</div>
                            </div>
                            <span class="text-slate-400">&rarr;</span>
                            <div class="text-right">
                                <div class="font-bold">{{ $jadwal->jam_tiba_format ?? '--:--' }}</div>
                                <div class="text-xs text-slate-500">{{ $jadwal->stasiun_tujuan }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2.5 text-sm border-b border-slate-200 pb-4 mb-4">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Harga per tiket</span>
                            <span class="font-semibold">{{ $jadwal->harga_format }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Kursi dipilih</span>
                            <span class="font-bold text-blue-700" x-text="selectedLabels.length ? selectedLabels.slice().sort().join(', ') : '-'"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Jumlah tiket</span>
                            <span class="font-semibold" x-text="selectedIds.length + ' tiket'"></span>
                        </div>
                    </div>

                    <div class="flex items-baseline justify-between mb-6">
                        <span class="text-sm font-bold text-slate-900">Total Bayar</span>
                        <span class="text-2xl font-extrabold text-blue-700" x-text="formatRp(selectedIds.length * harga)"></span>
                    </div>

                    <button type="submit"
                            :disabled="selectedIds.length === 0"
                            :class="selectedIds.length === 0 ? 'bg-slate-300 text-slate-500 cursor-not-allowed' : 'bg-amber-500 hover:bg-amber-600 text-slate-950 shadow-sm'"
                            class="w-full py-3 rounded-xl font-extrabold text-sm transition">
                        Lanjut ke Pembayaran &rarr;
                    </button>
                    <p class="text-[11px] text-slate-400 text-center mt-2" x-show="selectedIds.length === 0">
                        Pilih minimal 1 kursi pada denah di samping.
                    </p>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
