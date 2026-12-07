<?php

namespace App\Exports;

use App\Exports\Sheets\RingkasanSheet;
use App\Exports\Sheets\TransaksiSheet;
use App\Services\LaporanService;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * File Excel laporan berisi 2 sheet:
 *  1. Ringkasan  – total transaksi, pendapatan, denda, rekap per jenis kendaraan
 *  2. Transaksi  – rincian setiap pemesanan beserta pengembalian & denda
 */
class LaporanRentalExport implements WithMultipleSheets
{
    public function __construct(
        private string $dari,
        private string $sampai,
        private ?string $status = null,
    ) {
    }

    public function sheets(): array
    {
        $service = app(LaporanService::class);
        $data    = $service->transaksi($this->dari, $this->sampai, $this->status);

        return [
            new RingkasanSheet($service->ringkasan($data), $service->perJenis($data), $this->dari, $this->sampai),
            new TransaksiSheet($data, $this->dari, $this->sampai),
        ];
    }
}
