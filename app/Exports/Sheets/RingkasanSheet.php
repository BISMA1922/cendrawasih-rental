<?php

namespace App\Exports\Sheets;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class RingkasanSheet implements FromArray, WithTitle, WithEvents, WithColumnWidths
{
    private const FORMAT_RP = '"Rp "#,##0';

    // Posisi baris dihitung saat array dibangun, dipakai lagi untuk styling
    private int $barisAwalRingkasan = 5;
    private int $barisAkhirRingkasan = 0;
    private int $barisHeaderJenis = 0;
    private int $barisAkhirJenis = 0;

    public function __construct(
        private array $ringkasan,
        private Collection $perJenis,
        private string $dari,
        private string $sampai,
    ) {
    }

    public function title(): string
    {
        return 'Ringkasan';
    }

    public function columnWidths(): array
    {
        return ['A' => 34, 'B' => 14, 'C' => 14, 'D' => 20, 'E' => 18];
    }

    public function array(): array
    {
        $r = $this->ringkasan;

        $rows = [
            [strtoupper(config('rental.nama'))],
            ['RINGKASAN LAPORAN RENTAL KENDARAAN'],
            ['Periode: ' . tgl($this->dari, 'd F Y') . ' s/d ' . tgl($this->sampai, 'd F Y')],
            [''],
            ['Keterangan', 'Nilai'],
            ['Jumlah transaksi', $r['jumlah_transaksi']],
            ['  • Selesai', $r['selesai']],
            ['  • Masih berjalan', $r['berjalan']],
            ['  • Menunggu konfirmasi', $r['menunggu']],
            ['  • Dibatalkan', $r['dibatalkan']],
            ['  • Ditolak', $r['ditolak']],
            ['Transaksi kena denda keterlambatan', $r['jumlah_terlambat']],
            ['Total hari sewa', $r['total_hari_sewa']],
            ['Pendapatan sewa', $r['pendapatan_sewa']],
            ['Denda keterlambatan', $r['denda_keterlambatan']],
            ['Biaya kerusakan', $r['biaya_kerusakan']],
            ['Total denda', $r['total_denda']],
            ['TOTAL PENDAPATAN', $r['total_pendapatan']],
        ];
        $this->barisAkhirRingkasan = count($rows);

        $rows[] = [''];
        $rows[] = ['REKAP PER JENIS KENDARAAN'];
        $rows[] = ['Jenis Kendaraan', 'Transaksi', 'Hari Sewa', 'Pendapatan Sewa', 'Total Denda'];
        $this->barisHeaderJenis = count($rows);

        foreach ($this->perJenis as $j) {
            $rows[] = [$j['jenis'], $j['transaksi'], $j['hari_sewa'], $j['pendapatan'], $j['denda']];
        }
        if ($this->perJenis->isEmpty()) {
            $rows[] = ['Tidak ada data', 0, 0, 0, 0];
        }
        $this->barisAkhirJenis = count($rows);

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $s = $event->sheet->getDelegate();
                $headerStyle = [
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '104D8F']],
                ];
                $border = ['borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'BFBFBF']]]];

                foreach ([1, 2, 3] as $b) {
                    $s->mergeCells("A{$b}:E{$b}");
                    $s->getStyle("A{$b}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }
                $s->getStyle('A1')->getFont()->setBold(true)->setSize(16)->getColor()->setRGB('104D8F');
                $s->getStyle('A2')->getFont()->setBold(true)->setSize(12);
                $s->getStyle('A3')->getFont()->setItalic(true)->getColor()->setRGB('555555');

                // Tabel ringkasan
                $a = $this->barisAwalRingkasan;
                $z = $this->barisAkhirRingkasan;
                $s->getStyle("A{$a}:B{$a}")->applyFromArray($headerStyle);
                $s->getStyle("A{$a}:B{$z}")->applyFromArray($border);
                $s->getStyle('B' . ($z - 4) . ":B{$z}")->getNumberFormat()->setFormatCode(self::FORMAT_RP);
                $s->getStyle("A{$z}:B{$z}")->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E6F2FB']],
                ]);
                $s->getColumnDimension('B')->setWidth(20);

                // Rekap per jenis
                $h = $this->barisHeaderJenis;
                $e = $this->barisAkhirJenis;
                $s->getStyle('A' . ($h - 1))->getFont()->setBold(true);
                $s->getStyle("A{$h}:E{$h}")->applyFromArray($headerStyle);
                $s->getStyle("A{$h}:E{$e}")->applyFromArray($border);
                $s->getStyle("D" . ($h + 1) . ":E{$e}")->getNumberFormat()->setFormatCode(self::FORMAT_RP);
                $s->getStyle("B" . ($h + 1) . ":C{$e}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            },
        ];
    }
}
