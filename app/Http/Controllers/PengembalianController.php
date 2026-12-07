<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Pengembalian;
use App\Services\DendaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PengembalianController extends Controller
{
    public function __construct(private DendaService $denda)
    {
    }

    public function index(Request $request)
    {
        $pengembalian = Pengembalian::with(['pemesanan.pelanggan', 'pemesanan.kendaraan'])
            ->when($request->q, function ($q, $cari) {
                $q->whereHas('pemesanan', fn ($p) => $p->where('kode_pemesanan', 'like', "%{$cari}%")
                    ->orWhereHas('pelanggan', fn ($pl) => $pl->where('nama', 'like', "%{$cari}%")));
            })
            ->when($request->filter === 'terlambat', fn ($q) => $q->where('hari_terlambat', '>', 0))
            ->latest('tanggal_dikembalikan')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $belumKembali = Pemesanan::berjalan()->count();

        return view('pengembalian.index', compact('pengembalian', 'belumKembali'));
    }

    public function create(Request $request)
    {
        $berjalan = Pemesanan::berjalan()->with(['pelanggan', 'kendaraan'])
            ->orderBy('tanggal_kembali_rencana')->get();

        $pemesanan = null;
        $preview   = null;

        if ($request->filled('pemesanan_id')) {
            $pemesanan = $berjalan->firstWhere('id', $request->integer('pemesanan_id'));
            $preview   = $pemesanan ? $this->denda->hitung($pemesanan, today()) : null;
        }

        return view('pengembalian.create', compact('berjalan', 'pemesanan', 'preview'));
    }

    /** Endpoint AJAX untuk menghitung denda secara langsung di form. */
    public function hitungDenda(Request $request)
    {
        $request->validate([
            'pemesanan_id'         => ['required', Rule::exists('pemesanan', 'id')],
            'tanggal_dikembalikan' => ['required', 'date'],
            'biaya_kerusakan'      => ['nullable', 'integer', 'min:0'],
        ]);

        $pemesanan = Pemesanan::findOrFail($request->pemesanan_id);
        $hasil     = $this->denda->hitung(
            $pemesanan,
            $request->tanggal_dikembalikan,
            (int) $request->input('biaya_kerusakan', 0)
        );

        return response()->json($hasil + [
            'format' => collect($hasil)->except('hari_terlambat')->map(fn ($v) => rupiah($v)),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pemesanan_id'         => ['required', Rule::exists('pemesanan', 'id')],
            'tanggal_dikembalikan' => ['required', 'date'],
            'kondisi'              => ['required', Rule::in(array_keys(config('rental.kondisi_pengembalian')))],
            'biaya_kerusakan'      => ['nullable', 'integer', 'min:0'],
            'catatan'              => ['nullable', 'string', 'max:1000'],
        ], [], [
            'tanggal_dikembalikan' => 'tanggal dikembalikan',
            'biaya_kerusakan'      => 'biaya kerusakan',
        ]);

        $pengembalian = DB::transaction(function () use ($data, $request) {
            $pemesanan = Pemesanan::lockForUpdate()->with('kendaraan')->findOrFail($data['pemesanan_id']);

            if ($pemesanan->status !== 'berjalan') {
                throw ValidationException::withMessages([
                    'pemesanan_id' => 'Pemesanan ini sudah selesai atau dibatalkan.',
                ]);
            }

            if ($pemesanan->tanggal_sewa->gt($data['tanggal_dikembalikan'])) {
                throw ValidationException::withMessages([
                    'tanggal_dikembalikan' => 'Tanggal dikembalikan tidak boleh sebelum tanggal sewa (' . tgl($pemesanan->tanggal_sewa) . ').',
                ]);
            }

            $hitung = $this->denda->hitung(
                $pemesanan,
                $data['tanggal_dikembalikan'],
                (int) ($data['biaya_kerusakan'] ?? 0)
            );

            $pengembalian = Pengembalian::create([
                'pemesanan_id'         => $pemesanan->id,
                'user_id'              => $request->user()?->id,
                'tanggal_dikembalikan' => $data['tanggal_dikembalikan'],
                'hari_terlambat'       => $hitung['hari_terlambat'],
                'denda_keterlambatan'  => $hitung['denda_keterlambatan'],
                'kondisi'              => $data['kondisi'],
                'biaya_kerusakan'      => $hitung['biaya_kerusakan'],
                'total_denda'          => $hitung['total_denda'],
                'sisa_pembayaran'      => $hitung['sisa_pembayaran'],
                'catatan'              => $data['catatan'] ?? null,
            ]);

            $pemesanan->update(['status' => 'selesai']);

            // Kendaraan rusak berat langsung masuk perawatan
            $pemesanan->kendaraan->update([
                'status' => $data['kondisi'] === 'rusak_berat' ? 'perawatan' : 'tersedia',
            ]);

            return $pengembalian;
        });

        return redirect()->route('pengembalian.show', $pengembalian)
            ->with('success', 'Pengembalian kendaraan berhasil dicatat.');
    }

    public function show(Pengembalian $pengembalian)
    {
        $pengembalian->load(['pemesanan.pelanggan', 'pemesanan.kendaraan', 'user']);

        return view('pengembalian.show', compact('pengembalian'));
    }
}
