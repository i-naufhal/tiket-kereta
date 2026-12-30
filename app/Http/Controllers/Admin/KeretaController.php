<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kereta;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KeretaController extends Controller
{
    public function index(Request $request)
    {
        $query = Kereta::withCount('jadwals');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_kereta', 'like', "%{$search}%")
                    ->orWhere('kode_kereta', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        $keretas = $query->latest()->paginate(10)->withQueryString();

        return view('admin.kereta.index', compact('keretas'));
    }

    public function create()
    {
        return view('admin.kereta.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_kereta' => ['nullable', 'string', 'max:20', 'unique:keretas,kode_kereta'],
            'nama_kereta' => ['required', 'string', 'max:100'],
            'kelas' => ['required', 'in:Ekonomi,Bisnis,Eksekutif'],
            'kapasitas_kursi' => ['required', 'integer', 'min:8', 'max:120'],
            'fasilitas' => ['nullable', 'string', 'max:255'],
        ]);

        Kereta::create($validated);

        return redirect()->route('admin.kereta.index')
            ->with('success', 'Data kereta berhasil ditambahkan.');
    }

    public function edit(Kereta $kereta)
    {
        return view('admin.kereta.edit', compact('kereta'));
    }

    public function update(Request $request, Kereta $kereta)
    {
        $validated = $request->validate([
            'kode_kereta' => ['nullable', 'string', 'max:20', Rule::unique('keretas', 'kode_kereta')->ignore($kereta->id)],
            'nama_kereta' => ['required', 'string', 'max:100'],
            'kelas' => ['required', 'in:Ekonomi,Bisnis,Eksekutif'],
            'kapasitas_kursi' => ['required', 'integer', 'min:8', 'max:120'],
            'fasilitas' => ['nullable', 'string', 'max:255'],
        ]);

        $kereta->update($validated);

        return redirect()->route('admin.kereta.index')
            ->with('success', 'Data kereta berhasil diperbarui.');
    }

    public function destroy(Kereta $kereta)
    {
        $kereta->delete();

        return redirect()->route('admin.kereta.index')
            ->with('success', 'Data kereta berhasil dihapus.');
    }
}
