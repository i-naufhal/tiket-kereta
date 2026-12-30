<?php

namespace App\Http\Controllers;

use App\Models\Penumpang;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenumpangController extends Controller
{
    public function index(Request $request)
    {
        $penumpangs = $request->user()->penumpangs()->withCount('pemesanans')->latest()->get();

        return view('penumpang.index', compact('penumpangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penumpang' => ['required', 'string', 'max:100'],
            'nik' => ['required', 'digits:16', 'unique:penumpangs,nik'],
            'no_hp' => ['required', 'string', 'min:10', 'max:15'],
        ], [
            'nik.digits' => 'NIK harus terdiri dari tepat 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar di sistem.',
        ]);

        $request->user()->penumpangs()->create($validated);

        return back()->with('success', 'Data penumpang berhasil ditambahkan.');
    }

    public function update(Request $request, Penumpang $penumpang)
    {
        abort_unless($penumpang->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'nama_penumpang' => ['required', 'string', 'max:100'],
            'nik' => ['required', 'digits:16', Rule::unique('penumpangs', 'nik')->ignore($penumpang->id)],
            'no_hp' => ['required', 'string', 'min:10', 'max:15'],
        ]);

        $penumpang->update($validated);

        return back()->with('success', 'Data penumpang berhasil diperbarui.');
    }

    public function destroy(Request $request, Penumpang $penumpang)
    {
        abort_unless($penumpang->user_id === $request->user()->id, 403);

        if ($penumpang->pemesanans()->exists()) {
            return back()->with('error', 'Penumpang tidak dapat dihapus karena sudah memiliki riwayat pemesanan.');
        }

        $penumpang->delete();

        return back()->with('success', 'Data penumpang berhasil dihapus.');
    }
}
