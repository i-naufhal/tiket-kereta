@extends('layouts.admin')

@section('title', 'Detail Pemesanan ' . $pemesanan->kode_booking)

@section('content')
    <a href="{{ route('admin.pemesanan.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-blue-700 mb-5">
        &larr; Kembali ke Daftar Pemesanan
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-200">
                <div>
                    <div class="text-xs uppercase font-bold text-slate-400">Kode Booking</div>
                    <div class="font-mono text-2xl font-extrabold text-blue-700">{{ $pemesanan->kode_booking }}</div>
                </div>
                <span class="px-3.5 py-1 rounded-full text-xs font-bold border {{ $pemesanan->status_badge_class }}">{{ $pemesanan->status }}</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
                <div>
                    <h3 class="text-xs font-bold uppercase text-slate-400 mb-2">Informasi Kereta &amp; Rute</h3>
                    <div class="font-bold text-slate-900">{{ $pemesanan->jadwal->kereta->nama_kereta }} ({{ $pemesanan->jadwal->kereta->kelas }})</div>
                    <div class="text-slate-600 mt-1">{{ $pemesanan->jadwal->stasiun_asal }} &rarr; {{ $pemesanan->jadwal->stasiun_tujuan }}</div>
                    <div class="text-slate-500 text-xs mt-1">{{ $pemesanan->jadwal->tanggal_berangkat->translatedFormat('l, d F Y') }} &bull; {{ $pemesanan->jadwal->jam_berangkat_format }}</div>
                </div>
                <div>
                    <h3 class="text-xs font-bold uppercase text-slate-400 mb-2">Informasi Penumpang</h3>
                    <div class="font-bold text-slate-900">{{ $pemesanan->penumpang->nama_penumpang }}</div>
                    <div class="text-slate-600 font-mono text-xs mt-1">NIK: {{ $pemesanan->penumpang->nik }}</div>
                    <div class="text-slate-500 text-xs mt-1">No. HP: {{ $pemesanan->penumpang->no_hp }}</div>
                </div>
            </div>

            <div class="bg-slate-50 rounded-xl p-4 grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                <div>
                    <div class="text-[11px] uppercase text-slate-400 font-bold">Jumlah Tiket</div>
                    <div class="font-bold">{{ $pemesanan->jumlah_tiket }} tiket</div>
                </div>
                <div>
                    <div class="text-[11px] uppercase text-slate-400 font-bold">Nomor Kursi</div>
                    <div class="font-bold text-blue-700">{{ $pemesanan->nomor_kursi_list }}</div>
                </div>
                <div>
                    <div class="text-[11px] uppercase text-slate-400 font-bold">Metode Bayar</div>
                    <div class="font-bold">{{ $pemesanan->pembayaran?->metode ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-[11px] uppercase text-slate-400 font-bold">Total Harga</div>
                    <div class="font-extrabold text-slate-900">{{ $pemesanan->total_harga_format }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 h-fit space-y-3">
            <h3 class="text-sm font-bold text-slate-900 mb-2">Aksi Admin</h3>

            @if ($pemesanan->status === 'Pending')
                <form method="POST" action="{{ route('admin.pemesanan.konfirmasi', $pemesanan) }}">
                    @csrf
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition">
                        Konfirmasi Lunas
                    </button>
                </form>
            @endif

            @if ($pemesanan->status !== 'Dibatalkan')
                <form method="POST" action="{{ route('admin.pemesanan.batalkan', $pemesanan) }}" onsubmit="return confirm('Batalkan pesanan ini dan kembalikan kursi?')">
                    @csrf
                    <button type="submit" class="w-full py-2.5 rounded-xl border border-rose-200 text-rose-700 hover:bg-rose-50 text-sm font-bold transition">
                        Batalkan Pesanan
                    </button>
                </form>
            @endif

            <a href="{{ route('pemesanan.show', $pemesanan) }}" target="_blank" class="block w-full text-center py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold transition">
                Buka E-Tiket / Cetak
            </a>
        </div>
    </div>
@endsection
