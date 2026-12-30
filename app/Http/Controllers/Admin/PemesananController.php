<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $query = Pemesanan::with(['jadwal.kereta', 'penumpang', 'user', 'kursis', 'pembayaran']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_booking', 'like', "%{$search}%")
                    ->orWhereHas('penumpang', fn ($p) => $p->where('nama_penumpang', 'like', "%{$search}%")->orWhere('nik', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pemesanans = $query->latest()->paginate(12)->withQueryString();

        return view('admin.pemesanan.index', compact('pemesanans'));
    }

    public function show(Pemesanan $pemesanan)
    {
        $pemesanan->load(['jadwal.kereta', 'penumpang', 'user', 'kursis', 'pembayaran']);

        return view('admin.pemesanan.show', compact('pemesanan'));
    }

    public function konfirmasi(Pemesanan $pemesanan)
    {
        if ($pemesanan->status === 'Dibatalkan') {
            return back()->with('error', 'Pesanan yang sudah dibatalkan tidak dapat dikonfirmasi.');
        }

        DB::transaction(function () use ($pemesanan) {
            $pemesanan->update(['status' => 'Lunas']);
            Pembayaran::updateOrCreate(
                ['pemesanan_id' => $pemesanan->id],
                [
                    'total_bayar' => $pemesanan->total_harga,
                    'metode' => $pemesanan->pembayaran?->metode ?: 'Konfirmasi Admin',
                    'status' => 'Lunas',
                    'dibayar_pada' => now(),
                ]
            );
        });

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi menjadi Lunas.');
    }

    public function batalkan(Pemesanan $pemesanan)
    {
        if ($pemesanan->status === 'Dibatalkan') {
            return back()->with('error', 'Pesanan sudah dibatalkan.');
        }

        DB::transaction(function () use ($pemesanan) {
            $pemesanan->update(['status' => 'Dibatalkan']);
            $pemesanan->kursis()->update([
                'is_booked' => false,
                'pemesanan_id' => null,
            ]);
            if ($pemesanan->pembayaran) {
                $pemesanan->pembayaran->update(['status' => 'Dibatalkan']);
            }
        });

        return back()->with('success', 'Pesanan berhasil dibatalkan dan kursi telah dikembalikan.');
    }
}
