<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Pelanggan sekaligus akun login portal (guard "pelanggan").
 * Pelanggan yang diinput petugas tanpa password tetap valid, hanya belum bisa login.
 */
class Pelanggan extends Authenticatable
{
    protected $table = 'pelanggan';

    protected $fillable = [
        'nik', 'nama', 'jenis_kelamin', 'telepon', 'email', 'alamat', 'no_sim', 'password',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function pemesanan(): HasMany
    {
        return $this->hasMany(Pemesanan::class);
    }

    public function getPunyaAkunAttribute(): bool
    {
        return ! empty($this->password) && ! empty($this->email);
    }
}
