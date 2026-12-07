<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $pemesanan = Pemesanan::with(['pelanggan', 'kendaraan'])
            ->when($request->q, function ($q, $cari) {
                $q->where(fn ($w) => $w->where('kode_pemesanan', 'like', "%{$cari}%")
                    ->orWhereHas('pelanggan', fn ($p) => $p->where('nama', 'like', "%{$cari}%"))
                    ->orWhereHas('kendaraan', fn ($k) => $k->where('plat_nomor', 'like', "%{$cari}%")
                        ->orWhere('merk', 'like', "%{$cari}%")
                        ->orWhere('model', 'like', "%{$cari}%")));
            })
            ->when($request->status === 'terlambat', fn ($q) => $q->terlambat())
            ->when($request->status && $request->status !== 'terlambat',
                fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pemesanan.index', compact('pemesanan'));
    }

    public function create(Request $request)
    {
        return view('pemesanan.create', [
            'kendaraan'   => Kendaraan::tersedia()->orderBy('jenis')->orderBy('merk')->get(),
            'pelanggan'   => Pelanggan::orderBy('nama')->get(),
            'biayaSopir'  => config('rental.biaya_sopir_per_hari'),
            'pilihPelanggan' => $request->integer('pelanggan_id') ?: null,
            'pilihKendaraan' => $request->integer('kendaraan_id') ?: null,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id'            => ['required', Rule::exists('pelanggan', 'id')],
            'kendaraan_id'            => ['required', Rule::exists('kendaraan', 'id')],
            'tanggal_sewa'            => ['required', 'date'],
            'tanggal_kembali_rencana' => ['required', 'date', 'after:tanggal_sewa'],
            'dengan_sopir'            => ['nullable', 'boolean'],
            'uang_muka'               => ['nullable', 'integer', 'min:0'],
            'catatan'                 => ['nullable', 'string', 'max:1000'],
        ], [
            'tanggal_kembali_rencana.after' => 'Tanggal kembali harus setelah tanggal sewa (minimal 1 hari).',
        ], [
            'pelanggan_id' => 'pelanggan',
            'kendaraan_id' => 'kendaraan',
            'tanggal_kembali_rencana' => 'tanggal kembali',
        ]);

        $pemesanan = DB::transaction(function () use ($data, $request) {
            $kendaraan = Kendaraan::lockForUpdate()->findOrFail($data['kendaraan_id']);

            if ($kendaraan->status !== 'tersedia') {
                throw ValidationException::withMessages([
                    'kendaraan_id' => 'Kendaraan ini sedang tidak tersedia.',
                ]);
            }

            $lama       = Pemesanan::hitungLamaSewa($data['tanggal_sewa'], $data['tanggal_kembali_rencana']);
            $sopir      = $request->boolean('dengan_sopir');
            $biayaSopir = $sopir ? (int) config('rental.biaya_sopir_per_hari') : 0;
            $total      = $lama * ($kendaraan->harga_sewa_per_hari + $biayaSopir);
            $uangMuka   = min((int) ($data['uang_muka'] ?? 0), $total);

            $pemesanan = Pemesanan::create([
                'kode_pemesanan'          => Pemesanan::generateKode(),
                'pelanggan_id'            => $data['pelanggan_id'],
                'kendaraan_id'            => $kendaraan->id,
                'user_id'                 => $request->user()?->id,
                'tanggal_sewa'            => $data['tanggal_sewa'],
                'tanggal_kembali_rencana' => $data['tanggal_kembali_rencana'],
                'lama_sewa'               => $lama,
                'harga_per_hari'          => $kendaraan->harga_sewa_per_hari,
                'denda_per_hari'          => $kendaraan->denda_per_hari,
                'dengan_sopir'            => $sopir,
                'biaya_sopir_per_hari'    => $biayaSopir,
                'total_biaya'             => $total,
                'uang_muka'               => $uangMuka,
                'status'                  => 'berjalan',
                'sumber'                  => 'admin',
                'catatan'                 => $data['catatan'] ?? null,
            ]);

            $kendaraan->update(['status' => 'disewa']);

            return $pemesanan;
        });

        return redirect()->route('pemesanan.show', $pemesanan)
            ->with('success', "Pemesanan {$pemesanan->kode_pemesanan} berhasil dibuat.");
    }

    public function show(Pemesanan $pemesanan)
    {
        $pemesanan->load(['pelanggan', 'kendaraan', 'pengembalian', 'user']);

        return view('pemesanan.show', compact('pemesanan'));
    }

    public function batal(Pemesanan $pemesanan)
    {
        if (! in_array($pemesanan->status, ['berjalan', 'menunggu'], true)) {
            return back()->with('error', 'Hanya pemesanan yang menunggu atau sedang berjalan yang bisa dibatalkan.');
        }

        DB::transaction(function () use ($pemesanan) {
            $sedangDisewa = $pemesanan->status === 'berjalan';
            $pemesanan->update(['status' => 'dibatalkan']);

            if ($sedangDisewa) {
                $pemesanan->kendaraan()->update(['status' => 'tersedia']);
            }
        });

        return redirect()->route('pemesanan.show', $pemesanan)->with('success', 'Pemesanan dibatalkan.');
    }

    /** Setujui pesanan online: kendaraan langsung dipegang (status disewa). */
    public function konfirmasi(Request $request, Pemesanan $pemesanan)
    {
        $data = $request->validate([
            'uang_muka'     => ['nullable', 'integer', 'min:0'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($pemesanan->status !== 'menunggu') {
            return back()->with('error', 'Pesanan ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($pemesanan, $data, $request) {
            $kendaraan = Kendaraan::lockForUpdate()->findOrFail($pemesanan->kendaraan_id);

            if ($kendaraan->status !== 'tersedia') {
                throw ValidationException::withMessages([
                    'kendaraan_id' => "Kendaraan {$kendaraan->nama_lengkap} sedang {$kendaraan->status_label}. Tolak pesanan ini atau hubungi pelanggan untuk mengganti kendaraan.",
                ]);
            }

            $pemesanan->update([
                'status'        => 'berjalan',
                'user_id'       => $request->user()->id,
                'uang_muka'     => min((int) ($data['uang_muka'] ?? 0), $pemesanan->total_biaya),
                'catatan_admin' => $data['catatan_admin'] ?? null,
            ]);

            $kendaraan->update(['status' => 'disewa']);
        });

        return redirect()->route('pemesanan.show', $pemesanan)
            ->with('success', "Pesanan {$pemesanan->kode_pemesanan} dikonfirmasi. Kendaraan kini berstatus disewa.");
    }

    public function tolak(Request $request, Pemesanan $pemesanan)
    {
        $data = $request->validate([
            'catatan_admin' => ['required', 'string', 'max:1000'],
        ], [], ['catatan_admin' => 'alasan penolakan']);

        if ($pemesanan->status !== 'menunggu') {
            return back()->with('error', 'Pesanan ini sudah diproses sebelumnya.');
        }

        $pemesanan->update([
            'status'        => 'ditolak',
            'user_id'       => $request->user()->id,
            'catatan_admin' => $data['catatan_admin'],
        ]);

        return redirect()->route('pemesanan.show', $pemesanan)->with('success', 'Pesanan ditolak.');
    }
}
