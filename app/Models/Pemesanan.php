<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pemesanan extends Model
{
    protected $fillable = [
        'kode_booking',
        'user_id',
        'penumpang_id',
        'jadwal_id',
        'jumlah_tiket',
        'total_harga',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_tiket' => 'integer',
            'total_harga' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Pemesanan $pemesanan) {
            if (! $pemesanan->kode_booking) {
                $pemesanan->kode_booking = self::generateKodeBooking();
            }
        });
    }

    public static function generateKodeBooking(): string
    {
        do {
            $kode = 'TKI-'.now()->format('ymd').'-'.strtoupper(Str::random(4));
        } while (self::where('kode_booking', $kode)->exists());

        return $kode;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function penumpang()
    {
        return $this->belongsTo(Penumpang::class);
    }

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }

    public function kursis()
    {
        return $this->hasMany(Kursi::class);
    }

    public function getTotalHargaFormatAttribute(): string
    {
        return 'Rp '.number_format((float) $this->total_harga, 0, ',', '.');
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Lunas' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'Dibatalkan' => 'bg-rose-100 text-rose-800 border-rose-200',
            default => 'bg-amber-100 text-amber-800 border-amber-200',
        };
    }

    public function getNomorKursiListAttribute(): string
    {
        return $this->kursis->pluck('nomor_kursi')->sort()->implode(', ') ?: '-';
    }
}
