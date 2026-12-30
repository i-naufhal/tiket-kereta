<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Kursi;
use App\Models\Pemesanan;
use App\Models\Penumpang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Pemesanan::with(['jadwal.kereta', 'penumpang', 'kursis', 'pembayaran'])
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhereHas('penumpang', fn ($p) => $p->where('user_id', $user->id));
            });

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pemesanans = $query->latest()->paginate(10)->withQueryString();

        return view('pemesanan.index', compact('pemesanans'));
    }

    public function create(Request $request, Jadwal $jadwal)
    {
        abort_if($jadwal->status !== 'Aktif', 404, 'Jadwal sudah tidak aktif.');

        // Pastikan kursi tersedia jika jadwal belum punya kursi
        if ($jadwal->kursis()->count() === 0) {
            $jadwal->generateKursi($jadwal->kereta?->kapasitas_kursi ?: 40);
        }

        $jadwal->load(['kereta', 'kursis' => fn ($q) => $q->orderBy('id')]);
        $penumpangs = $request->user()->penumpangs()->orderBy('nama_penumpang')->get();

        return view('pemesanan.create', compact('jadwal', 'penumpangs'));
    }

    public function store(Request $request, Jadwal $jadwal)
    {
        abort_if($jadwal->status !== 'Aktif', 404, 'Jadwal sudah tidak aktif.');

        $mode = $request->input('mode_penumpang', 'baru');

        $rules = [
            'kursi_ids' => ['required', 'array', 'min:1', 'max:6'],
            'kursi_ids.*' => ['integer', 'distinct', 'exists:kursis,id'],
            'mode_penumpang' => ['required', 'in:tersimpan,baru'],
        ];

        if ($mode === 'tersimpan') {
            $rules['penumpang_id'] = ['required', 'exists:penumpangs,id'];
        } else {
            $rules['nama_penumpang'] = ['required', 'string', 'max:100'];
            $rules['nik'] = ['required', 'digits:16'];
            $rules['no_hp'] = ['required', 'string', 'min:10', 'max:15'];
        }

        $validated = $request->validate($rules, [
            'kursi_ids.required' => 'Pilih minimal 1 kursi sebelum melanjutkan.',
            'kursi_ids.max' => 'Maksimal 6 kursi per pemesanan.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka.',
        ]);

        $user = $request->user();

        $pemesanan = DB::transaction(function () use ($validated, $mode, $jadwal, $user) {
            // Kunci baris kursi untuk mencegah double-booking
            $kursis = Kursi::where('jadwal_id', $jadwal->id)
                ->whereIn('id', $validated['kursi_ids'])
                ->lockForUpdate()
                ->get();

            if ($kursis->count() !== count($validated['kursi_ids'])) {
                throw ValidationException::withMessages([
                    'kursi_ids' => 'Beberapa kursi yang dipilih tidak valid untuk jadwal ini.',
                ]);
            }

            if ($kursis->contains('is_booked', true)) {
                throw ValidationException::withMessages([
                    'kursi_ids' => 'Maaf, salah satu kursi yang Anda pilih baru saja dipesan orang lain. Silakan pilih kursi lain.',
                ]);
            }

            if ($mode === 'tersimpan') {
                $penumpang = Penumpang::where('id', $validated['penumpang_id'])
                    ->where('user_id', $user->id)
                    ->firstOrFail();
            } else {
                $penumpang = Penumpang::where('nik', $validated['nik'])->first();
                if ($penumpang) {
                    if ($penumpang->user_id !== $user->id) {
                        throw ValidationException::withMessages([
                            'nik' => 'NIK tersebut sudah terdaftar pada akun lain.',
                        ]);
                    }
                    $penumpang->update([
                        'nama_penumpang' => $validated['nama_penumpang'],
                        'no_hp' => $validated['no_hp'],
                    ]);
                } else {
                    $penumpang = Penumpang::create([
                        'user_id' => $user->id,
                        'nama_penumpang' => $validated['nama_penumpang'],
                        'nik' => $validated['nik'],
                        'no_hp' => $validated['no_hp'],
                    ]);
                }
            }

            $jumlahTiket = $kursis->count();
            $totalHarga = $jumlahTiket * $jadwal->harga;

            $pemesanan = Pemesanan::create([
                'user_id' => $user->id,
                'penumpang_id' => $penumpang->id,
                'jadwal_id' => $jadwal->id,
                'jumlah_tiket' => $jumlahTiket,
                'total_harga' => $totalHarga,
                'status' => 'Pending',
            ]);

            Kursi::whereIn('id', $kursis->pluck('id'))->update([
                'is_booked' => true,
                'pemesanan_id' => $pemesanan->id,
            ]);

            return $pemesanan;
        });

        return redirect()
            ->route('pembayaran.show', $pemesanan)
            ->with('success', 'Pesanan berhasil dibuat! Silakan selesaikan pembayaran.');
    }

    public function show(Request $request, Pemesanan $pemesanan)
    {
        $user = $request->user();
        $isOwner = $pemesanan->user_id === $user->id || $pemesanan->penumpang?->user_id === $user->id;
        abort_unless($isOwner || $user->isAdmin(), 403);

        $pemesanan->load(['jadwal.kereta', 'penumpang', 'kursis', 'pembayaran']);

        return view('pemesanan.show', compact('pemesanan'));
    }

    public function cancel(Request $request, Pemesanan $pemesanan)
    {
        $user = $request->user();
        $isOwner = $pemesanan->user_id === $user->id || $pemesanan->penumpang?->user_id === $user->id;
        abort_unless($isOwner || $user->isAdmin(), 403);

        if ($pemesanan->status !== 'Pending') {
            return back()->with('error', 'Hanya pesanan berstatus Pending yang dapat dibatalkan.');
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
