<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kereta extends Model
{
    protected $fillable = [
        'kode_kereta',
        'nama_kereta',
        'kelas',
        'kapasitas_kursi',
        'fasilitas',
    ];

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);
    }

    public function jadwal()
    {
        return $this->jadwals();
    }

    public function getKelasBadgeClassAttribute(): string
    {
        return match ($this->kelas) {
            'Eksekutif' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            'Bisnis' => 'bg-amber-100 text-amber-800 border-amber-200',
            default => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        };
    }

    public function getFasilitasListAttribute(): array
    {
        if (! $this->fasilitas) {
            return match ($this->kelas) {
                'Eksekutif' => ['AC', 'Kursi Reclining', 'Stop Kontak', 'Makan', 'Wi-Fi'],
                'Bisnis' => ['AC', 'Kursi Nyaman', 'Stop Kontak', 'Bantal'],
                default => ['AC', 'Stop Kontak', 'Bagasi'],
            };
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->fasilitas))));
    }
}
