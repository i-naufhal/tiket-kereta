<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pembayaran extends Model
{
    protected $fillable = [
        'kode_pembayaran',
        'pemesanan_id',
        'total_bayar',
        'metode',
        'status',
        'dibayar_pada',
    ];

    protected function casts(): array
    {
        return [
            'total_bayar' => 'decimal:2',
            'dibayar_pada' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Pembayaran $pembayaran) {
            if (! $pembayaran->kode_pembayaran) {
                $pembayaran->kode_pembayaran = 'PAY-'.now()->format('ymd').'-'.strtoupper(Str::random(5));
            }
        });
    }

    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class);
    }

    public function getTotalBayarFormatAttribute(): string
    {
        return 'Rp '.number_format((float) $this->total_bayar, 0, ',', '.');
    }
}
