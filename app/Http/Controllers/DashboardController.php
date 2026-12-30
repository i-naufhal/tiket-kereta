<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $pemesanans = Pemesanan::with(['jadwal.kereta', 'penumpang', 'kursis', 'pembayaran'])
            ->where('user_id', $user->id)
            ->orWhereHas('penumpang', fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->take(5)
            ->get();

        $allUserOrders = Pemesanan::query()
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhereHas('penumpang', fn ($p) => $p->where('user_id', $user->id));
            });

        $stats = [
            'total' => (clone $allUserOrders)->count(),
            'lunas' => (clone $allUserOrders)->where('status', 'Lunas')->count(),
            'pending' => (clone $allUserOrders)->where('status', 'Pending')->count(),
            'penumpang' => $user->penumpangs()->count(),
        ];

        $stasiunAsalList = Jadwal::query()->distinct()->orderBy('stasiun_asal')->pluck('stasiun_asal');
        $stasiunTujuanList = Jadwal::query()->distinct()->orderBy('stasiun_tujuan')->pluck('stasiun_tujuan');

        return view('dashboard', compact('pemesanans', 'stats', 'stasiunAsalList', 'stasiunTujuanList'));
    }
}
