<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $pelanggan = Pelanggan::withCount('pemesanan')
            ->when($request->q, function ($q, $cari) {
                $q->where(fn ($w) => $w->where('nama', 'like', "%{$cari}%")
                    ->orWhere('nik', 'like', "%{$cari}%")
                    ->orWhere('telepon', 'like', "%{$cari}%"));
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        return view('pelanggan.create', ['pelanggan' => new Pelanggan(['jenis_kelamin' => 'L'])]);
    }

    public function store(Request $request)
    {
        $pelanggan = Pelanggan::create($this->validasi($request));

        // Jika dibuka dari form pemesanan, kembali ke sana dengan pelanggan terpilih
        if ($request->input('kembali') === 'pemesanan') {
            return redirect()->route('pemesanan.create', ['pelanggan_id' => $pelanggan->id])
                ->with('success', 'Pelanggan baru ditambahkan.');
        }

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $pelanggan->update($this->validasi($request, $pelanggan));

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        if ($pelanggan->pemesanan()->exists()) {
            return back()->with('error', 'Pelanggan tidak bisa dihapus karena memiliki riwayat pemesanan.');
        }

        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil dihapus.');
    }

    private function validasi(Request $request, ?Pelanggan $pelanggan = null): array
    {
        return $request->validate([
            'nik'           => ['required', 'digits:16', Rule::unique('pelanggan')->ignore($pelanggan?->id)],
            'nama'          => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'telepon'       => ['required', 'string', 'max:20'],
            'email'         => ['nullable', 'email', 'max:100', Rule::unique('pelanggan')->ignore($pelanggan?->id)],
            'alamat'        => ['required', 'string', 'max:500'],
            'no_sim'        => ['nullable', 'string', 'max:30'],
        ], [], [
            'nik'           => 'NIK',
            'jenis_kelamin' => 'jenis kelamin',
            'no_sim'        => 'nomor SIM',
        ]);
    }
}
