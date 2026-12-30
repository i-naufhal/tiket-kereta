<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $query = Jadwal::with('kereta')
            ->withCount(['kursis as kursi_tersedia_count' => fn ($q) => $q->where('is_booked', false)])
            ->aktif();

        if ($request->filled('asal')) {
            $query->where('stasiun_asal', 'like', '%'.$request->asal.'%');
        }

        if ($request->filled('tujuan')) {
            $query->where('stasiun_tujuan', 'like', '%'.$request->tujuan.'%');
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_berangkat', $request->tanggal);
        } else {
            $query->whereDate('tanggal_berangkat', '>=', now()->toDateString());
        }

        if ($request->filled('kelas')) {
            $query->whereHas('kereta', fn ($q) => $q->where('kelas', $request->kelas));
        }

        match ($request->get('urut')) {
            'harga_tertinggi' => $query->orderByDesc('harga'),
            'jam_terawal' => $query->orderBy('tanggal_berangkat')->orderBy('jam_berangkat'),
            'jam_terakhir' => $query->orderBy('tanggal_berangkat')->orderByDesc('jam_berangkat'),
            default => $query->orderBy('harga'),
        };

        $jadwals = $query->paginate(9)->withQueryString();

        $stasiunAsalList = Jadwal::query()->distinct()->orderBy('stasiun_asal')->pluck('stasiun_asal');
        $stasiunTujuanList = Jadwal::query()->distinct()->orderBy('stasiun_tujuan')->pluck('stasiun_tujuan');

        return view('jadwal.index', compact('jadwals', 'stasiunAsalList', 'stasiunTujuanList'));
    }

    public function show(Jadwal $jadwal)
    {
        $jadwal->load(['kereta', 'kursis' => fn ($q) => $q->orderBy('id')]);
        $kursiTersedia = $jadwal->kursis->where('is_booked', false)->count();
        $totalKursi = $jadwal->kursis->count();

        return view('jadwal.show', compact('jadwal', 'kursiTersedia', 'totalKursi'));
    }
}
