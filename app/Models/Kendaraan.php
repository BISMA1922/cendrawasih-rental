<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kendaraan extends Model
{
    protected $table = 'kendaraan';

    public const STATUS = [
        'tersedia'  => 'Tersedia',
        'disewa'    => 'Disewa',
        'perawatan' => 'Perawatan',
    ];

    protected $fillable = [
        'kode_kendaraan', 'merk', 'model', 'jenis', 'plat_nomor', 'tahun', 'warna',
        'kapasitas', 'transmisi', 'bahan_bakar', 'harga_sewa_per_hari', 'denda_per_hari',
        'status', 'foto', 'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tahun'               => 'integer',
            'kapasitas'           => 'integer',
            'harga_sewa_per_hari' => 'integer',
            'denda_per_hari'      => 'integer',
        ];
    }

    public function pemesanan(): HasMany
    {
        return $this->hasMany(Pemesanan::class);
    }

    public function scopeTersedia(Builder $query): Builder
    {
        return $query->where('status', 'tersedia');
    }

    public function getNamaLengkapAttribute(): string
    {
        return trim("{$this->merk} {$this->model}");
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'tersedia'  => 'success',
            'disewa'    => 'warning',
            'perawatan' => 'secondary',
            default     => 'light',
        };
    }

    public static function generateKode(): string
    {
        $nomor = (int) static::max('id') + 1;

        do {
            $kode = 'KND-' . str_pad((string) $nomor, 3, '0', STR_PAD_LEFT);
            $nomor++;
        } while (static::where('kode_kendaraan', $kode)->exists());

        return $kode;
    }
}
