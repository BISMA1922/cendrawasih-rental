<?php

namespace App\Http\Controllers;

use App\Exports\KendaraanExport;
use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class KendaraanController extends Controller
{
    public function index(Request $request)
    {
        $kendaraan = Kendaraan::query()
            ->when($request->q, function ($q, $cari) {
                $q->where(fn ($w) => $w->where('merk', 'like', "%{$cari}%")
                    ->orWhere('model', 'like', "%{$cari}%")
                    ->orWhere('plat_nomor', 'like', "%{$cari}%")
                    ->orWhere('kode_kendaraan', 'like', "%{$cari}%"));
            })
            ->when($request->jenis, fn ($q, $jenis) => $q->where('jenis', $jenis))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->orderBy('kode_kendaraan')
            ->paginate(10)
            ->withQueryString();

        return view('kendaraan.index', compact('kendaraan'));
    }

    public function create()
    {
        return view('kendaraan.create', [
            'kendaraan' => new Kendaraan([
                'kode_kendaraan' => Kendaraan::generateKode(),
                'kapasitas'      => 4,
                'tahun'          => now()->year,
                'status'         => 'tersedia',
            ]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('kendaraan', 'public');
        }

        Kendaraan::create($data);

        return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil ditambahkan.');
    }

    public function show(Kendaraan $kendaraan)
    {
        $riwayat = $kendaraan->pemesanan()->with(['pelanggan', 'pengembalian'])
            ->latest('tanggal_sewa')->paginate(10);

        return view('kendaraan.show', compact('kendaraan', 'riwayat'));
    }

    public function edit(Kendaraan $kendaraan)
    {
        return view('kendaraan.edit', compact('kendaraan'));
    }

    public function update(Request $request, Kendaraan $kendaraan)
    {
        $data = $this->validasi($request, $kendaraan);

        // Status "disewa" hanya diatur otomatis oleh pemesanan/pengembalian
        if ($kendaraan->status === 'disewa') {
            $data['status'] = 'disewa';
        }

        if ($request->hasFile('foto')) {
            if ($kendaraan->foto) {
                Storage::disk('public')->delete($kendaraan->foto);
            }
            $data['foto'] = $request->file('foto')->store('kendaraan', 'public');
        }

        $kendaraan->update($data);

        return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function destroy(Kendaraan $kendaraan)
    {
        if ($kendaraan->pemesanan()->exists()) {
            return back()->with('error', 'Kendaraan tidak bisa dihapus karena sudah memiliki riwayat pemesanan. Ubah statusnya menjadi "Perawatan" bila tidak ingin disewakan.');
        }

        if ($kendaraan->foto) {
            Storage::disk('public')->delete($kendaraan->foto);
        }

        $kendaraan->delete();

        return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil dihapus.');
    }

    public function export()
    {
        return Excel::download(new KendaraanExport(), 'data-kendaraan-' . now()->format('Ymd') . '.xlsx');
    }

    private function validasi(Request $request, ?Kendaraan $kendaraan = null): array
    {
        $id = $kendaraan?->id;

        return $request->validate([
            'kode_kendaraan'      => ['required', 'string', 'max:20', Rule::unique('kendaraan')->ignore($id)],
            'merk'                => ['required', 'string', 'max:50'],
            'model'               => ['required', 'string', 'max:80'],
            'jenis'               => ['required', Rule::in(config('rental.jenis_kendaraan'))],
            'plat_nomor'          => ['required', 'string', 'max:15', Rule::unique('kendaraan')->ignore($id)],
            'tahun'               => ['required', 'integer', 'min:1990', 'max:' . (now()->year + 1)],
            'warna'               => ['nullable', 'string', 'max:30'],
            'kapasitas'           => ['required', 'integer', 'min:1', 'max:80'],
            'transmisi'           => ['required', Rule::in(config('rental.transmisi'))],
            'bahan_bakar'         => ['required', Rule::in(config('rental.bahan_bakar'))],
            'harga_sewa_per_hari' => ['required', 'integer', 'min:0'],
            'denda_per_hari'      => ['required', 'integer', 'min:0'],
            'status'              => ['required', Rule::in(['tersedia', 'perawatan', 'disewa'])],
            'foto'                => ['nullable', 'image', 'max:2048'],
            'keterangan'          => ['nullable', 'string', 'max:1000'],
        ], [], [
            'harga_sewa_per_hari' => 'harga sewa per hari',
            'denda_per_hari'      => 'denda per hari',
            'plat_nomor'          => 'plat nomor',
            'kode_kendaraan'      => 'kode kendaraan',
        ]);
    }
}
