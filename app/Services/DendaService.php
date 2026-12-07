<?php

namespace App\Services;

use App\Models\Pemesanan;
use Carbon\Carbon;

/**
 * Perhitungan denda keterlambatan pengembalian kendaraan.
 *
 * Aturan:
 *  - Hari terlambat  = selisih hari antara tanggal kembali rencana dan tanggal dikembalikan
 *                      (dikembalikan pada/ sebelum tanggal rencana = 0 hari).
 *  - Denda terlambat = hari terlambat x denda per hari (snapshot dari kendaraan saat dipesan).
 *  - Total denda     = denda terlambat + biaya kerusakan.
 *  - Sisa bayar      = (total biaya sewa - uang muka) + total denda.
 */
class DendaService
{
    public function hariTerlambat(string|Carbon $tanggalRencana, string|Carbon $tanggalKembali): int
    {
        $rencana = Carbon::parse($tanggalRencana)->startOfDay();
        $kembali = Carbon::parse($tanggalKembali)->startOfDay();

        return max(0, (int) $rencana->diffInDays($kembali, false));
    }

    /**
     * @return array{hari_terlambat:int, denda_per_hari:int, denda_keterlambatan:int,
     *               biaya_kerusakan:int, total_denda:int, sisa_sewa:int, sisa_pembayaran:int}
     */
    public function hitung(Pemesanan $pemesanan, string|Carbon $tanggalKembali, int $biayaKerusakan = 0): array
    {
        $hariTerlambat      = $this->hariTerlambat($pemesanan->tanggal_kembali_rencana, $tanggalKembali);
        $dendaPerHari       = (int) $pemesanan->denda_per_hari;
        $dendaKeterlambatan = $hariTerlambat * $dendaPerHari;
        $biayaKerusakan     = max(0, $biayaKerusakan);
        $totalDenda         = $dendaKeterlambatan + $biayaKerusakan;
        $sisaSewa           = max(0, (int) $pemesanan->total_biaya - (int) $pemesanan->uang_muka);

        return [
            'hari_terlambat'      => $hariTerlambat,
            'denda_per_hari'      => $dendaPerHari,
            'denda_keterlambatan' => $dendaKeterlambatan,
            'biaya_kerusakan'     => $biayaKerusakan,
            'total_denda'         => $totalDenda,
            'sisa_sewa'           => $sisaSewa,
            'sisa_pembayaran'     => $sisaSewa + $totalDenda,
        ];
    }
}
