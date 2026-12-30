<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Kereta;

class HomeController extends Controller
{
    public function index()
    {
        $stasiunAsalList = Jadwal::query()
            ->distinct()
            ->orderBy('stasiun_asal')
            ->pluck('stasiun_asal');

        $stasiunTujuanList = Jadwal::query()
            ->distinct()
            ->orderBy('stasiun_tujuan')
            ->pluck('stasiun_tujuan');

        $featuredJadwals = Jadwal::with('kereta')
            ->withCount(['kursis as kursi_tersedia_count' => fn ($q) => $q->where('is_booked', false)])
            ->aktif()
            ->whereDate('tanggal_berangkat', '>=', now()->toDateString())
            ->orderBy('tanggal_berangkat')
            ->orderBy('jam_berangkat')
            ->take(6)
            ->get();

        $stats = [
            'kereta' => Kereta::count(),
            'jadwal' => Jadwal::aktif()->whereDate('tanggal_berangkat', '>=', now()->toDateString())->count(),
            'rute' => Jadwal::query()->select('stasiun_asal', 'stasiun_tujuan')->distinct()->get()->count(),
        ];

        $popularRoutes = [
            ['asal' => 'Gambir (GMR)', 'tujuan' => 'Bandung (BD)', 'durasi' => '2j 45m', 'harga' => 'Rp 200.000'],
            ['asal' => 'Gambir (GMR)', 'tujuan' => 'Yogyakarta (YK)', 'durasi' => '6j 15m', 'harga' => 'Rp 410.000'],
            ['asal' => 'Gambir (GMR)', 'tujuan' => 'Surabaya Pasarturi (SBI)', 'durasi' => '8j 5m', 'harga' => 'Rp 485.000'],
            ['asal' => 'Pasar Senen (PSE)', 'tujuan' => 'Malang (ML)', 'durasi' => '15j 25m', 'harga' => 'Rp 175.000'],
        ];

        return view('welcome', compact('stasiunAsalList', 'stasiunTujuanList', 'featuredJadwals', 'stats', 'popularRoutes'));
    }
}
