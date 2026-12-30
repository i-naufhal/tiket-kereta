<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Kereta;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pendapatan' => (float) Pembayaran::where('status', 'Lunas')->sum('total_bayar'),
            'total_pemesanan' => Pemesanan::count(),
            'pemesanan_lunas' => Pemesanan::where('status', 'Lunas')->count(),
            'pemesanan_pending' => Pemesanan::where('status', 'Pending')->count(),
            'total_kereta' => Kereta::count(),
            'jadwal_aktif' => Jadwal::aktif()->count(),
            'total_user' => User::where('role', 'user')->count(),
        ];

        $recentPemesanans = Pemesanan::with(['jadwal.kereta', 'penumpang', 'kursis', 'pembayaran'])
            ->latest()
            ->take(8)
            ->get();

        // Pendapatan berdasarkan kelas kereta
        $pendapatanPerKelas = DB::table('pemesanans')
            ->join('jadwals', 'pemesanans.jadwal_id', '=', 'jadwals.id')
            ->join('keretas', 'jadwals.kereta_id', '=', 'keretas.id')
            ->where('pemesanans.status', 'Lunas')
            ->select('keretas.kelas', DB::raw('SUM(pemesanans.total_harga) as total'), DB::raw('SUM(pemesanans.jumlah_tiket) as tiket'))
            ->groupBy('keretas.kelas')
            ->get()
            ->keyBy('kelas');

        $kelasChart = collect(['Eksekutif', 'Bisnis', 'Ekonomi'])->map(function ($kelas) use ($pendapatanPerKelas) {
            return [
                'kelas' => $kelas,
                'total' => (float) ($pendapatanPerKelas[$kelas]->total ?? 0),
                'tiket' => (int) ($pendapatanPerKelas[$kelas]->tiket ?? 0),
            ];
        });

        $maxPendapatan = max(1, $kelasChart->max('total'));

        return view('admin.dashboard', compact('stats', 'recentPemesanans', 'kelasChart', 'maxPendapatan'));
    }
}
