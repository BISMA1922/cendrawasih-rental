<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';

    protected $fillable = [
        'pemesanan_id', 'user_id', 'tanggal_dikembalikan', 'hari_terlambat',
        'denda_keterlambatan', 'kondisi', 'biaya_kerusakan', 'total_denda',
        'sisa_pembayaran', 'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_dikembalikan' => 'date',
            'hari_terlambat'       => 'integer',
            'denda_keterlambatan'  => 'integer',
            'biaya_kerusakan'      => 'integer',
            'total_denda'          => 'integer',
            'sisa_pembayaran'      => 'integer',
        ];
    }

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getKondisiLabelAttribute(): string
    {
        return config('rental.kondisi_pengembalian')[$this->kondisi] ?? $this->kondisi;
    }

    public function getKondisiBadgeAttribute(): string
    {
        return match ($this->kondisi) {
            'baik'         => 'success',
            'rusak_ringan' => 'warning',
            'rusak_berat'  => 'danger',
            default        => 'secondary',
        };
    }
}
