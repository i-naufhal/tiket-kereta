<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $fillable = [
        'kereta_id',
        'stasiun_asal',
        'stasiun_tujuan',
        'tanggal_berangkat',
        'jam_berangkat',
        'jam_tiba',
        'estimasi',
        'harga',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_berangkat' => 'date',
            'harga' => 'integer',
        ];
    }

    public function kereta()
    {
        return $this->belongsTo(Kereta::class);
    }

    public function pemesanans()
    {
        return $this->hasMany(Pemesanan::class);
    }

    public function pemesanan()
    {
        return $this->pemesanans();
    }

    public function kursis()
    {
        return $this->hasMany(Kursi::class);
    }

    public function kursi()
    {
        return $this->kursis();
    }

    public function kursiTersedia()
    {
        return $this->hasMany(Kursi::class)->where('is_booked', false);
    }

    public function getJumlahKursiTersediaAttribute(): int
    {
        if (array_key_exists('kursi_tersedia_count', $this->attributes)) {
            return (int) $this->attributes['kursi_tersedia_count'];
        }

        return $this->kursis()->where('is_booked', false)->count();
    }

    public function getHargaFormatAttribute(): string
    {
        return 'Rp '.number_format($this->harga, 0, ',', '.');
    }

    public function getJamBerangkatFormatAttribute(): string
    {
        return Carbon::parse($this->jam_berangkat)->format('H:i');
    }

    public function getJamTibaFormatAttribute(): ?string
    {
        return $this->jam_tiba ? Carbon::parse($this->jam_tiba)->format('H:i') : null;
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Selesai' => 'bg-slate-100 text-slate-700',
            'Dibatalkan' => 'bg-rose-100 text-rose-700',
            default => 'bg-emerald-100 text-emerald-700',
        };
    }

    /**
     * Generate seats for this schedule based on train capacity (4 seats per row: A, B, C, D).
     */
    public function generateKursi(?int $jumlah = null): int
    {
        $total = $jumlah ?? ($this->kereta?->kapasitas_kursi ?: 40);
        $existingCount = $this->kursis()->count();
        if ($existingCount > 0) {
            return 0;
        }

        $kolom = ['A', 'B', 'C', 'D'];
        $rows = (int) ceil($total / 4);
        $created = 0;
        $now = now();
        $batch = [];

        for ($r = 1; $r <= $rows; $r++) {
            foreach ($kolom as $k) {
                if ($created >= $total) {
                    break;
                }
                $batch[] = [
                    'jadwal_id' => $this->id,
                    'nomor_kursi' => $r.$k,
                    'is_booked' => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                $created++;
            }
        }

        if ($batch) {
            Kursi::insert($batch);
        }

        return $created;
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'Aktif');
    }
}
