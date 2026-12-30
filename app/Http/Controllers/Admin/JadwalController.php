<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Kereta;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $query = Jadwal::with('kereta')
            ->withCount([
                'kursis',
                'kursis as kursi_tersedia_count' => fn ($q) => $q->where('is_booked', false),
                'pemesanans',
            ]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('stasiun_asal', 'like', "%{$search}%")
                    ->orWhere('stasiun_tujuan', 'like', "%{$search}%")
                    ->orWhereHas('kereta', fn ($k) => $k->where('nama_kereta', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_berangkat', $request->tanggal);
        }

        $jadwals = $query->orderByDesc('tanggal_berangkat')->orderBy('jam_berangkat')->paginate(10)->withQueryString();

        return view('admin.jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        $keretas = Kereta::orderBy('nama_kereta')->get();

        return view('admin.jadwal.create', compact('keretas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kereta_id' => ['required', 'exists:keretas,id'],
            'stasiun_asal' => ['required', 'string', 'max:100'],
            'stasiun_tujuan' => ['required', 'string', 'max:100', 'different:stasiun_asal'],
            'tanggal_berangkat' => ['required', 'date'],
            'jam_berangkat' => ['required'],
            'jam_tiba' => ['nullable'],
            'estimasi' => ['nullable', 'string', 'max:50'],
            'harga' => ['required', 'integer', 'min:10000'],
            'status' => ['required', 'in:Aktif,Selesai,Dibatalkan'],
        ], [
            'stasiun_tujuan.different' => 'Stasiun tujuan tidak boleh sama dengan stasiun asal.',
        ]);

        $jadwal = Jadwal::create($validated);
        $jumlahKursi = $jadwal->generateKursi($jadwal->kereta?->kapasitas_kursi ?: 40);

        return redirect()->route('admin.jadwal.index')
            ->with('success', "Jadwal berhasil ditambahkan dengan {$jumlahKursi} kursi otomatis.");
    }

    public function edit(Jadwal $jadwal)
    {
        $keretas = Kereta::orderBy('nama_kereta')->get();

        return view('admin.jadwal.edit', compact('jadwal', 'keretas'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $validated = $request->validate([
            'kereta_id' => ['required', 'exists:keretas,id'],
            'stasiun_asal' => ['required', 'string', 'max:100'],
            'stasiun_tujuan' => ['required', 'string', 'max:100', 'different:stasiun_asal'],
            'tanggal_berangkat' => ['required', 'date'],
            'jam_berangkat' => ['required'],
            'jam_tiba' => ['nullable'],
            'estimasi' => ['nullable', 'string', 'max:50'],
            'harga' => ['required', 'integer', 'min:10000'],
            'status' => ['required', 'in:Aktif,Selesai,Dibatalkan'],
        ]);

        $jadwal->update($validated);

        if ($jadwal->kursis()->count() === 0) {
            $jadwal->generateKursi($jadwal->kereta?->kapasitas_kursi ?: 40);
        }

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }
}
