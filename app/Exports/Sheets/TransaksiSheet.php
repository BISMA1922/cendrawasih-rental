<?php

namespace App\Exports\Sheets;

use App\Models\Pemesanan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class TransaksiSheet implements FromCollection, WithHeadings, WithMapping, WithTitle,
    WithCustomStartCell, WithEvents, WithColumnFormatting, ShouldAutoSize
{
    private const KOLOM_AKHIR = 'Q';
    private const BARIS_HEADER = 5;
    private const FORMAT_RP = '"Rp "#,##0';

    private int $nomor = 0;

    public function __construct(
        private Collection $data,
        private string $dari,
        private string $sampai,
    ) {
    }

    public function collection(): Collection
    {
        return $this->data;
    }

    public function title(): string
    {
        return 'Transaksi';
    }

    public function startCell(): string
    {
        return 'A' . self::BARIS_HEADER;
    }

    public function headings(): array
    {
        return [
            'No', 'Kode Pemesanan', 'Tgl Sewa', 'Tgl Kembali (Rencana)', 'Tgl Dikembalikan',
            'Pelanggan', 'Telepon', 'Kendaraan', 'Plat Nomor', 'Lama Sewa (hari)',
            'Biaya Sewa', 'Hari Terlambat', 'Denda Keterlambatan', 'Biaya Kerusakan',
            'Total Denda', 'Total Pendapatan', 'Status',
        ];
    }

    /** @param Pemesanan $p */
    public function map($p): array
    {
        $this->nomor++;
        $kembali = $p->pengembalian;
        $batal   = ! $p->dihitung;

        $status = $p->status_label;
        if ($p->terlambat) {
            $status .= ' (Terlambat ' . $p->hari_terlambat_berjalan . ' hr)';
        }

        return [
            $this->nomor,
            $p->kode_pemesanan,
            $p->tanggal_sewa->format('d/m/Y'),
            $p->tanggal_kembali_rencana->format('d/m/Y'),
            $kembali?->tanggal_dikembalikan?->format('d/m/Y') ?? '-',
            $p->pelanggan->nama ?? '-',
            $p->pelanggan->telepon ?? '-',
            $p->kendaraan->nama_lengkap ?? '-',
            $p->kendaraan->plat_nomor ?? '-',
            $p->lama_sewa,
            $batal ? 0 : $p->total_biaya,
            $kembali->hari_terlambat ?? 0,
            $kembali->denda_keterlambatan ?? 0,
            $kembali->biaya_kerusakan ?? 0,
            $kembali->total_denda ?? 0,
            $batal ? 0 : $p->total_biaya + ($kembali->total_denda ?? 0),
            $status,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'K' => self::FORMAT_RP,
            'M' => self::FORMAT_RP,
            'N' => self::FORMAT_RP,
            'O' => self::FORMAT_RP,
            'P' => self::FORMAT_RP,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet  = $event->sheet->getDelegate();
                $akhir  = self::KOLOM_AKHIR;
                $header = self::BARIS_HEADER;
                $jumlah = $this->data->count();
                $barisData  = $header + max($jumlah, 0);
                $barisTotal = $barisData + 1;

                // ---- Judul ----
                $sheet->mergeCells("A1:{$akhir}1");
                $sheet->mergeCells("A2:{$akhir}2");
                $sheet->mergeCells("A3:{$akhir}3");
                $sheet->setCellValue('A1', strtoupper(config('rental.nama')));
                $sheet->setCellValue('A2', 'LAPORAN TRANSAKSI RENTAL KENDARAAN');
                $sheet->setCellValue('A3', 'Periode: ' . tgl($this->dari, 'd F Y') . ' s/d ' . tgl($this->sampai, 'd F Y')
                    . '   |   Dicetak: ' . now()->locale('id')->translatedFormat('d F Y H:i'));

                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16)->getColor()->setRGB('104D8F');
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
                $sheet->getStyle('A3')->getFont()->setItalic(true)->setSize(10)->getColor()->setRGB('555555');
                $sheet->getStyle('A1:A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // ---- Header tabel ----
                $sheet->getStyle("A{$header}:{$akhir}{$header}")->applyFromArray([
                    'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '104D8F']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER,
                                    'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                ]);
                $sheet->getRowDimension($header)->setRowHeight(32);

                // ---- Baris total ----
                $sheet->mergeCells("A{$barisTotal}:I{$barisTotal}");
                $sheet->setCellValue("A{$barisTotal}", 'TOTAL');
                $awalData = $header + 1;
                foreach (['J', 'K', 'L', 'M', 'N', 'O', 'P'] as $kol) {
                    $sheet->setCellValue("{$kol}{$barisTotal}",
                        $jumlah > 0 ? "=SUM({$kol}{$awalData}:{$kol}{$barisData})" : 0);
                }
                foreach (['K', 'M', 'N', 'O', 'P'] as $kol) {
                    $sheet->getStyle("{$kol}{$barisTotal}")->getNumberFormat()->setFormatCode(self::FORMAT_RP);
                }
                $sheet->getStyle("A{$barisTotal}:{$akhir}{$barisTotal}")->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E6F2FB']],
                ]);
                $sheet->getStyle("A{$barisTotal}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // ---- Border & perataan ----
                $sheet->getStyle("A{$header}:{$akhir}{$barisTotal}")->getBorders()
                    ->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('BFBFBF');
                $sheet->getStyle("A{$awalData}:A{$barisData}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("C{$awalData}:E{$barisData}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("J{$awalData}:J{$barisTotal}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("L{$awalData}:L{$barisTotal}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Sorot baris yang kena denda keterlambatan
                for ($r = $awalData; $r <= $barisData; $r++) {
                    if ((int) $sheet->getCell("L{$r}")->getValue() > 0) {
                        $sheet->getStyle("L{$r}:M{$r}")->getFont()->getColor()->setRGB('B42318');
                    }
                }

                $sheet->freezePane('A' . ($header + 1));
                $sheet->setAutoFilter("A{$header}:{$akhir}{$barisData}");
                $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
                $sheet->getPageSetup()->setFitToWidth(1)->setFitToHeight(0);
            },
        ];
    }
}
