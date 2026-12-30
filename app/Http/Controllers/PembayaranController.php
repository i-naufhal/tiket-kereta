<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    private const METODE_OPTIONS = [
        'QRIS' => [
            'label' => 'QRIS Instant',
            'desc' => 'Scan QR dari GoPay, OVO, DANA, ShopeePay, atau Mobile Banking.',
            'badge' => 'Tercepat',
        ],
        'Transfer Bank BCA' => [
            'label' => 'Virtual Account BCA',
            'desc' => 'Verifikasi otomatis 24/7 tanpa biaya tambahan.',
            'badge' => 'Populer',
        ],
        'Transfer Bank Mandiri' => [
            'label' => 'Virtual Account Mandiri',
            'desc' => 'Bayar lewat Livin by Mandiri atau ATM Mandiri.',
            'badge' => null,
        ],
        'E-Wallet DANA' => [
            'label' => 'DANA / E-Wallet',
            'desc' => 'Pembayaran instan dari saldo dompet digital Anda.',
            'badge' => null,
        ],
    ];

    public function show(Request $request, Pemesanan $pemesanan)
    {
        $user = $request->user();
        $isOwner = $pemesanan->user_id === $user->id || $pemesanan->penumpang?->user_id === $user->id;
        abort_unless($isOwner || $user->isAdmin(), 403);

        $pemesanan->load(['jadwal.kereta', 'penumpang', 'kursis', 'pembayaran']);

        if ($pemesanan->status === 'Lunas') {
            return redirect()->route('pemesanan.show', $pemesanan)
                ->with('success', 'Pesanan ini sudah lunas. Berikut E-Tiket Anda.');
        }

        if ($pemesanan->status === 'Dibatalkan') {
            return redirect()->route('pemesanan.show', $pemesanan)
                ->with('error', 'Pesanan ini sudah dibatalkan.');
        }

        $metodeOptions = self::METODE_OPTIONS;

        return view('pembayaran.show', compact('pemesanan', 'metodeOptions'));
    }

    public function store(Request $request, Pemesanan $pemesanan)
    {
        $user = $request->user();
        $isOwner = $pemesanan->user_id === $user->id || $pemesanan->penumpang?->user_id === $user->id;
        abort_unless($isOwner || $user->isAdmin(), 403);

        if ($pemesanan->status !== 'Pending') {
            return redirect()->route('pemesanan.show', $pemesanan)
                ->with('error', 'Pembayaran tidak dapat diproses untuk status pesanan ini.');
        }

        $validated = $request->validate([
            'metode' => ['required', 'in:'.implode(',', array_keys(self::METODE_OPTIONS))],
        ]);

        DB::transaction(function () use ($pemesanan, $validated) {
            Pembayaran::updateOrCreate(
                ['pemesanan_id' => $pemesanan->id],
                [
                    'total_bayar' => $pemesanan->total_harga,
                    'metode' => $validated['metode'],
                    'status' => 'Lunas',
                    'dibayar_pada' => now(),
                ]
            );

            $pemesanan->update(['status' => 'Lunas']);
        });

        return redirect()
            ->route('pemesanan.show', $pemesanan)
            ->with('success', 'Pembayaran berhasil dikonfirmasi! E-Tiket Anda sudah siap.');
    }
}
