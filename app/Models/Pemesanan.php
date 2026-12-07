<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';

    public const STATUS = [
        'menunggu'   => 'Menunggu Konfirmasi',
        'berjalan'   => 'Berjalan',
        'selesai'    => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
        'ditolak'    => 'Ditolak',
    ];

    /** Status yang tidak dihitung sebagai pendapatan. */
    public const STATUS_TIDAK_DIHITUNG = ['menunggu', 'dibatalkan', 'ditolak'];

    protected $fillable = [
        'kode_pemesanan', 'pelanggan_id', 'kendaraan_id', 'user_id',
        'tanggal_sewa', 'tanggal_kembali_rencana', 'lama_sewa',
        'harga_per_hari', 'denda_per_hari', 'dengan_sopir', 'biaya_sopir_per_hari',
        'total_biaya', 'uang_muka', 'status', 'sumber', 'catatan', 'catatan_admin',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_sewa'            => 'date',
            'tanggal_kembali_rencana' => 'date',
            'lama_sewa'               => 'integer',
            'harga_per_hari'          => 'integer',
            'denda_per_hari'          => 'integer',
            'dengan_sopir'            => 'boolean',
            'biaya_sopir_per_hari'    => 'integer',
            'total_biaya'             => 'integer',
            'uang_muka'               => 'integer',
        ];
    }

    /* ---------------- Relasi ---------------- */

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pengembalian(): HasOne
    {
        return $this->hasOne(Pengembalian::class);
    }

    /* ---------------- Scope ---------------- */

    public function scopeBerjalan(Builder $query): Builder
    {
        return $query->where('status', 'berjalan');
    }

    public function scopeMenunggu(Builder $query): Builder
    {
        return $query->where('status', 'menunggu');
    }

    public function scopeTerlambat(Builder $query): Builder
    {
        return $query->where('status', 'berjalan')
            ->whereDate('tanggal_kembali_rencana', '<', today());
    }

    /* ---------------- Accessor ---------------- */

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusBadgeAttribute(): string
    {
        if ($this->terlambat) {
            return 'danger';
        }

        return match ($this->status) {
            'menunggu'   => 'info',
            'berjalan'   => 'primary',
            'selesai'    => 'success',
            'dibatalkan' => 'secondary',
            'ditolak'    => 'dark',
            default      => 'light',
        };
    }

    /** Apakah transaksi ini dihitung sebagai pendapatan. */
    public function getDihitungAttribute(): bool
    {
        return ! in_array($this->status, self::STATUS_TIDAK_DIHITUNG, true);
    }

    /** Sedang disewa dan sudah melewati tanggal kembali rencana. */
    public function getTerlambatAttribute(): bool
    {
        return $this->status === 'berjalan'
            && today()->gt($this->tanggal_kembali_rencana);
    }

    /** Jumlah hari terlambat per hari ini (hanya untuk pemesanan yang masih berjalan). */
    public function getHariTerlambatBerjalanAttribute(): int
    {
        if ($this->status !== 'berjalan') {
            return 0;
        }

        return max(0, (int) $this->tanggal_kembali_rencana->copy()->startOfDay()
            ->diffInDays(today(), false));
    }

    /** Sisa tagihan sewa (belum termasuk denda). */
    public function getSisaSewaAttribute(): int
    {
        return max(0, $this->total_biaya - $this->uang_muka);
    }

    /* ---------------- Helper ---------------- */

    public static function hitungLamaSewa(string|Carbon $mulai, string|Carbon $selesai): int
    {
        $mulai   = Carbon::parse($mulai)->startOfDay();
        $selesai = Carbon::parse($selesai)->startOfDay();

        return max(1, (int) $mulai->diffInDays($selesai, false));
    }

    public static function generateKode(): string
    {
        $prefix = 'PSN-' . now()->format('Ymd') . '-';
        $urut   = static::where('kode_pemesanan', 'like', $prefix . '%')->count() + 1;

        do {
            $kode = $prefix . str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
            $urut++;
        } while (static::where('kode_pemesanan', $kode)->exists());

        return $kode;
    }
}
