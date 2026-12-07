<?php

namespace App\Services;

use App\Models\Pemesanan;
use Illuminate\Support\Collection;

class LaporanService
{
    /** Ambil transaksi berdasarkan tanggal sewa dalam periode. */
    public function transaksi(string $dari, string $sampai, ?string $status = null): Collection
    {
        return Pemesanan::with(['pelanggan', 'kendaraan', 'pengembalian'])
            ->whereDate('tanggal_sewa', '>=', $dari)
            ->whereDate('tanggal_sewa', '<=', $sampai)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderBy('tanggal_sewa')
            ->orderBy('id')
            ->get();
    }

    public function ringkasan(Collection $data): array
    {
        $aktif = $data->filter(fn ($p) => $p->dihitung);

        $dendaTerlambat = $aktif->sum(fn ($p) => $p->pengembalian?->denda_keterlambatan ?? 0);
        $biayaKerusakan = $aktif->sum(fn ($p) => $p->pengembalian?->biaya_kerusakan ?? 0);
        $pendapatanSewa = $aktif->sum('total_biaya');

        return [
            'jumlah_transaksi'    => $data->count(),
            'selesai'             => $data->where('status', 'selesai')->count(),
            'berjalan'            => $data->where('status', 'berjalan')->count(),
            'menunggu'            => $data->where('status', 'menunggu')->count(),
            'dibatalkan'          => $data->where('status', 'dibatalkan')->count(),
            'ditolak'             => $data->where('status', 'ditolak')->count(),
            'jumlah_terlambat'    => $aktif->filter(fn ($p) => ($p->pengembalian?->hari_terlambat ?? 0) > 0)->count(),
            'total_hari_sewa'     => $aktif->sum('lama_sewa'),
            'pendapatan_sewa'     => $pendapatanSewa,
            'denda_keterlambatan' => $dendaTerlambat,
            'biaya_kerusakan'     => $biayaKerusakan,
            'total_denda'         => $dendaTerlambat + $biayaKerusakan,
            'total_pendapatan'    => $pendapatanSewa + $dendaTerlambat + $biayaKerusakan,
        ];
    }

    /** Rekap per jenis kendaraan (tanpa transaksi menunggu/batal/ditolak). */
    public function perJenis(Collection $data): Collection
    {
        return $data->filter(fn ($p) => $p->dihitung)
            ->groupBy(fn ($p) => $p->kendaraan->jenis ?? '-')
            ->map(fn (Collection $items, $jenis) => [
                'jenis'      => $jenis,
                'transaksi'  => $items->count(),
                'hari_sewa'  => $items->sum('lama_sewa'),
                'pendapatan' => $items->sum('total_biaya'),
                'denda'      => $items->sum(fn ($p) => $p->pengembalian?->total_denda ?? 0),
            ])
            ->sortByDesc('pendapatan')
            ->values();
    }
}
