<?php

namespace App\Exports;

use App\Models\Kendaraan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KendaraanExport implements FromCollection, WithHeadings, WithMapping, WithStyles,
    WithColumnFormatting, WithTitle, ShouldAutoSize
{
    private int $nomor = 0;

    public function collection(): Collection
    {
        return Kendaraan::withCount('pemesanan')->orderBy('kode_kendaraan')->get();
    }

    public function title(): string
    {
        return 'Data Kendaraan';
    }

    public function headings(): array
    {
        return [
            'No', 'Kode', 'Merk', 'Model', 'Jenis', 'Plat Nomor', 'Tahun', 'Warna',
            'Kapasitas', 'Transmisi', 'Bahan Bakar', 'Harga Sewa / Hari', 'Denda / Hari',
            'Status', 'Jumlah Disewa',
        ];
    }

    /** @param Kendaraan $k */
    public function map($k): array
    {
        return [
            ++$this->nomor, $k->kode_kendaraan, $k->merk, $k->model, $k->jenis, $k->plat_nomor,
            $k->tahun, $k->warna, $k->kapasitas, $k->transmisi, $k->bahan_bakar,
            $k->harga_sewa_per_hari, $k->denda_per_hari, $k->status_label, $k->pemesanan_count,
        ];
    }

    public function columnFormats(): array
    {
        return ['L' => '"Rp "#,##0', 'M' => '"Rp "#,##0'];
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->freezePane('A2');

        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '104D8F']],
            ],
        ];
    }
}
