<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Pemesanan;
use App\Models\Pengembalian;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $statusKendaraan = Kendaraan::selectRaw('status, count(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $awalBulan  = now()->startOfMonth()->toDateString();
        $akhirBulan = now()->endOfMonth()->toDateString();

        $pendapatanSewa = Pemesanan::whereNotIn('status', Pemesanan::STATUS_TIDAK_DIHITUNG)
            ->whereDate('tanggal_sewa', '>=', $awalBulan)
            ->whereDate('tanggal_sewa', '<=', $akhirBulan)
            ->sum('total_biaya');

        $dendaBulanIni = Pengembalian::whereDate('tanggal_dikembalikan', '>=', $awalBulan)
            ->whereDate('tanggal_dikembalikan', '<=', $akhirBulan)
            ->sum('total_denda');

        return view('dashboard', [
            'totalKendaraan'  => $statusKendaraan->sum(),
            'tersedia'        => $statusKendaraan['tersedia'] ?? 0,
            'disewa'          => $statusKendaraan['disewa'] ?? 0,
            'perawatan'       => $statusKendaraan['perawatan'] ?? 0,
            'berjalan'        => Pemesanan::berjalan()->count(),
            'pendapatanSewa'  => $pendapatanSewa,
            'dendaBulanIni'   => $dendaBulanIni,
            'menunggu'        => Pemesanan::menunggu()->with(['pelanggan', 'kendaraan'])
                                    ->oldest()->get(),
            'terlambat'       => Pemesanan::terlambat()->with(['pelanggan', 'kendaraan'])
                                    ->orderBy('tanggal_kembali_rencana')->get(),
            'jatuhTempo'      => Pemesanan::berjalan()->with(['pelanggan', 'kendaraan'])
                                    ->whereDate('tanggal_kembali_rencana', today())->get(),
            'terbaru'         => Pemesanan::with(['pelanggan', 'kendaraan'])->latest()->take(6)->get(),
        ]);
    }
}
