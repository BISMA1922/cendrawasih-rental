<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class PortalController extends Controller
{
    /** Halaman depan publik: katalog kendaraan yang tersedia. */
    public function beranda(Request $request)
    {
        $kendaraan = Kendaraan::tersedia()
            ->when($request->jenis, fn ($q, $jenis) => $q->where('jenis', $jenis))
            ->orderBy('jenis')
            ->orderBy('harga_sewa_per_hari')
            ->get();

        return view('portal.beranda', [
            'kendaraan'  => $kendaraan,
            'biayaSopir' => config('rental.biaya_sopir_per_hari'),
        ]);
    }

    public function dashboard()
    {
        $pelanggan = $this->pelanggan();

        $pesanan = $pelanggan->pemesanan()
            ->with(['kendaraan', 'pengembalian'])
            ->latest()
            ->paginate(10);

        return view('portal.dashboard', [
            'pelanggan' => $pelanggan,
            'pesanan'   => $pesanan,
            'aktif'     => $pelanggan->pemesanan()->whereIn('status', ['menunggu', 'berjalan'])->count(),
            'selesai'   => $pelanggan->pemesanan()->where('status', 'selesai')->count(),
        ]);
    }

    public function create(Request $request)
    {
        return view('portal.pesan', [
            'kendaraan'      => Kendaraan::tersedia()->orderBy('jenis')->orderBy('merk')->get(),
            'biayaSopir'     => config('rental.biaya_sopir_per_hari'),
            'pilihKendaraan' => $request->integer('kendaraan_id') ?: null,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kendaraan_id'            => ['required', Rule::exists('kendaraan', 'id')],
            'tanggal_sewa'            => ['required', 'date', 'after_or_equal:today'],
            'tanggal_kembali_rencana' => ['required', 'date', 'after:tanggal_sewa'],
            'dengan_sopir'            => ['nullable', 'boolean'],
            'catatan'                 => ['nullable', 'string', 'max:1000'],
        ], [
            'tanggal_sewa.after_or_equal'   => 'Tanggal sewa tidak boleh sebelum hari ini.',
            'tanggal_kembali_rencana.after' => 'Tanggal kembali harus setelah tanggal sewa (minimal 1 hari).',
        ], [
            'kendaraan_id' => 'kendaraan',
            'tanggal_kembali_rencana' => 'tanggal kembali',
        ]);

        $pelanggan = $this->pelanggan();

        // Batasi agar satu pelanggan tidak menumpuk permintaan yang belum dikonfirmasi
        if ($pelanggan->pemesanan()->menunggu()->count() >= 3) {
            throw ValidationException::withMessages([
                'kendaraan_id' => 'Anda masih punya 3 pesanan yang menunggu konfirmasi. Tunggu konfirmasi petugas terlebih dahulu.',
            ]);
        }

        $kendaraan = Kendaraan::findOrFail($data['kendaraan_id']);
        if ($kendaraan->status !== 'tersedia') {
            throw ValidationException::withMessages(['kendaraan_id' => 'Maaf, kendaraan ini baru saja tidak tersedia.']);
        }

        $lama       = Pemesanan::hitungLamaSewa($data['tanggal_sewa'], $data['tanggal_kembali_rencana']);
        $sopir      = $request->boolean('dengan_sopir');
        $biayaSopir = $sopir ? (int) config('rental.biaya_sopir_per_hari') : 0;

        $pemesanan = Pemesanan::create([
            'kode_pemesanan'          => Pemesanan::generateKode(),
            'pelanggan_id'            => $pelanggan->id,
            'kendaraan_id'            => $kendaraan->id,
            'tanggal_sewa'            => $data['tanggal_sewa'],
            'tanggal_kembali_rencana' => $data['tanggal_kembali_rencana'],
            'lama_sewa'               => $lama,
            'harga_per_hari'          => $kendaraan->harga_sewa_per_hari,
            'denda_per_hari'          => $kendaraan->denda_per_hari,
            'dengan_sopir'            => $sopir,
            'biaya_sopir_per_hari'    => $biayaSopir,
            'total_biaya'             => $lama * ($kendaraan->harga_sewa_per_hari + $biayaSopir),
            'uang_muka'               => 0,
            'status'                  => 'menunggu',   // kendaraan baru dipegang setelah dikonfirmasi petugas
            'sumber'                  => 'online',
            'catatan'                 => $data['catatan'] ?? null,
        ]);

        return redirect()->route('portal.pesanan.show', $pemesanan)
            ->with('success', 'Pesanan terkirim! Petugas kami akan segera menghubungi Anda untuk konfirmasi.');
    }

    public function show(Pemesanan $pemesanan)
    {
        $this->pastikanMilikSendiri($pemesanan);
        $pemesanan->load(['kendaraan', 'pengembalian']);

        return view('portal.show', compact('pemesanan'));
    }

    public function batal(Pemesanan $pemesanan)
    {
        $this->pastikanMilikSendiri($pemesanan);

        if ($pemesanan->status !== 'menunggu') {
            return back()->with('error', 'Pesanan yang sudah dikonfirmasi hanya bisa dibatalkan dengan menghubungi petugas.');
        }

        $pemesanan->update(['status' => 'dibatalkan']);

        return back()->with('success', 'Pesanan dibatalkan.');
    }

    public function profil()
    {
        return view('portal.profil', ['pelanggan' => $this->pelanggan()]);
    }

    public function updateProfil(Request $request)
    {
        $pelanggan = $this->pelanggan();

        $data = $request->validate([
            'nama'             => ['required', 'string', 'max:100'],
            'telepon'          => ['required', 'string', 'max:20'],
            'email'            => ['required', 'email', 'max:100', Rule::unique('pelanggan')->ignore($pelanggan->id)],
            'alamat'           => ['required', 'string', 'max:500'],
            'no_sim'           => ['nullable', 'string', 'max:30'],
            'password_lama'    => ['nullable', 'required_with:password', 'current_password:pelanggan'],
            'password'         => ['nullable', 'confirmed', Password::min(8)],
        ], [
            'password_lama.current_password' => 'Password lama salah.',
            'password_lama.required_with'    => 'Isi password lama untuk mengganti password.',
        ]);

        unset($data['password_lama']);
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $pelanggan->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    private function pelanggan(): Pelanggan
    {
        return Auth::guard('pelanggan')->user();
    }

    private function pastikanMilikSendiri(Pemesanan $pemesanan): void
    {
        abort_unless((int) $pemesanan->pelanggan_id === (int) $this->pelanggan()->id, 404);
    }
}
