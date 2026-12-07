<?php

use Carbon\Carbon;

if (! function_exists('rupiah')) {
    function rupiah(int|float|null $angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('tgl')) {
    /** Format tanggal Indonesia, contoh: 29 Nov 2026 */
    function tgl($tanggal, string $format = 'd M Y'): string
    {
        if (empty($tanggal)) {
            return '-';
        }

        return Carbon::parse($tanggal)->locale('id')->translatedFormat($format);
    }
}
