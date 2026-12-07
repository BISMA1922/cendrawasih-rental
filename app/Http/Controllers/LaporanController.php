<?php

namespace App\Http\Controllers;

use App\Exports\LaporanRentalExport;
use App\Models\Pemesanan;
use App\Services\LaporanService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function __construct(private LaporanService $laporan)
    {
    }

    public function index(Request $request)
    {
        [$dari, $sampai, $status] = $this->filter($request);

        $data = $this->laporan->transaksi($dari, $sampai, $status);

        return view('laporan.index', [
            'data'     => $data,
            'ringkasan' => $this->laporan->ringkasan($data),
            'perJenis' => $this->laporan->perJenis($data),
            'dari'     => $dari,
            'sampai'   => $sampai,
            'status'   => $status,
        ]);
    }

    public function export(Request $request)
    {
        [$dari, $sampai, $status] = $this->filter($request);

        $namaFile = 'laporan-rental-' . str_replace('-', '', $dari) . '-' . str_replace('-', '', $sampai) . '.xlsx';

        return Excel::download(new LaporanRentalExport($dari, $sampai, $status), $namaFile);
    }

    /** @return array{0:string,1:string,2:?string} */
    private function filter(Request $request): array
    {
        $request->validate([
            'dari'   => ['nullable', 'date'],
            'sampai' => array_filter(['nullable', 'date', $request->filled('dari') ? 'after_or_equal:dari' : null]),
            'status' => ['nullable', Rule::in(array_keys(Pemesanan::STATUS))],
        ]);

        return [
            $request->input('dari', now()->startOfMonth()->toDateString()),
            $request->input('sampai', now()->endOfMonth()->toDateString()),
            $request->input('status') ?: null,
        ];
    }
}
