<?php

namespace Database\Seeders;

use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Models\Pemesanan;
use App\Models\Pengembalian;
use App\Models\User;
use App\Services\DendaService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@cendrawasih.test'],
            ['name' => 'Admin Cendrawasih', 'password' => Hash::make('password')]
        );

        // ---------------- Kendaraan ----------------
        $daftar = [
            ['Toyota', 'Avanza 1.5 G', 'Mobil', 'PA 1234 AB', 2022, 'Putih', 7, 'Manual', 'Bensin', 350000, 50000],
            ['Toyota', 'Kijang Innova Reborn', 'Mobil', 'PA 2345 BC', 2023, 'Hitam', 7, 'Matic', 'Solar', 600000, 100000],
            ['Mitsubishi', 'Pajero Sport Dakar', 'Mobil', 'PA 3456 CD', 2023, 'Abu-abu', 7, 'Matic', 'Solar', 1200000, 200000],
            ['Toyota', 'Fortuner VRZ', 'Mobil', 'PA 4567 DE', 2022, 'Putih', 7, 'Matic', 'Solar', 1100000, 200000],
            ['Honda', 'Brio Satya', 'Mobil', 'PA 5678 EF', 2021, 'Merah', 5, 'Manual', 'Bensin', 300000, 50000],
            ['Daihatsu', 'Xenia R', 'Mobil', 'PA 6789 FG', 2021, 'Silver', 7, 'Manual', 'Bensin', 325000, 50000],
            ['Toyota', 'Hiace Commuter', 'Minibus', 'PA 7890 GH', 2022, 'Putih', 15, 'Manual', 'Solar', 1300000, 250000],
            ['Isuzu', 'Elf Long NLR', 'Minibus', 'PA 8901 HI', 2020, 'Putih', 19, 'Manual', 'Solar', 1100000, 200000],
            ['Mercedes-Benz', 'OH 1526 (Medium Bus)', 'Bus', 'PA 9012 IJ', 2019, 'Hijau', 35, 'Manual', 'Solar', 2800000, 500000],
            ['Honda', 'Vario 160', 'Motor', 'PA 4321 KL', 2023, 'Hitam', 2, 'Matic', 'Bensin', 100000, 25000],
            ['Yamaha', 'NMAX 155', 'Motor', 'PA 5432 LM', 2023, 'Biru', 2, 'Matic', 'Bensin', 125000, 25000],
        ];

        $kendaraan = collect($daftar)->map(function ($k, $i) {
            return Kendaraan::updateOrCreate(['plat_nomor' => $k[3]], [
                'kode_kendaraan'      => 'KND-' . str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT),
                'merk'                => $k[0],
                'model'               => $k[1],
                'jenis'               => $k[2],
                'tahun'               => $k[4],
                'warna'               => $k[5],
                'kapasitas'           => $k[6],
                'transmisi'           => $k[7],
                'bahan_bakar'         => $k[8],
                'harga_sewa_per_hari' => $k[9],
                'denda_per_hari'      => $k[10],
                // status sengaja tidak di-set: kendaraan baru otomatis "tersedia" (default kolom),
                // dan menjalankan ulang db:seed tidak mengubah status kendaraan yang sedang disewa
            ]);
        });

        // ---------------- Pelanggan ----------------
        // Dua pelanggan pertama punya akun portal (password: "password"), sisanya data dari petugas
        $pelanggan = collect([
            ['9171010101900001', 'Yohanes Wenda', 'L', '081234500001', 'Jl. Raya Abepura No. 12', 'yohanes@contoh.test'],
            ['9171010202910002', 'Maria Kogoya', 'P', '081234500002', 'Jl. Ahmad Yani No. 7', 'maria@contoh.test'],
            ['9171010303920003', 'Budi Santoso', 'L', '081234500003', 'Jl. Sam Ratulangi No. 21', null],
            ['9171010404930004', 'Siti Rahmawati', 'P', '081234500004', 'Jl. Pasir Dua No. 3', null],
            ['9171010505940005', 'Petrus Rumbiak', 'L', '081234500005', 'Jl. Kotaraja Dalam No. 9', null],
        ])->map(function ($p) {
            $pl = Pelanggan::updateOrCreate(['nik' => $p[0]], array_filter([
                'nama' => $p[1], 'jenis_kelamin' => $p[2], 'telepon' => $p[3], 'alamat' => $p[4],
                'no_sim' => 'SIM-' . substr($p[0], -6),
                'email' => $p[5],
            ]));

            // Password hanya diisi bila belum ada, supaya db:seed ulang tidak mereset password pelanggan
            if ($p[5] && empty($pl->password)) {
                $pl->update(['password' => 'password']); // di-hash otomatis oleh cast "hashed"
            }

            return $pl;
        });

        if (Pemesanan::exists()) {
            return; // jangan gandakan transaksi contoh
        }

        $denda = app(DendaService::class);

        // Helper buat pemesanan contoh
        $buat = function (Kendaraan $k, Pelanggan $p, string $mulai, string $selesai, bool $sopir = false, int $dp = 0) use ($admin) {
            $lama  = Pemesanan::hitungLamaSewa($mulai, $selesai);
            $sopirHarian = $sopir ? (int) config('rental.biaya_sopir_per_hari') : 0;
            $total = $lama * ($k->harga_sewa_per_hari + $sopirHarian);

            $pm = Pemesanan::create([
                'kode_pemesanan'          => 'PSN-' . str_replace('-', '', $mulai) . '-' . str_pad((string) (Pemesanan::count() + 1), 4, '0', STR_PAD_LEFT),
                'pelanggan_id'            => $p->id,
                'kendaraan_id'            => $k->id,
                'user_id'                 => $admin->id,
                'tanggal_sewa'            => $mulai,
                'tanggal_kembali_rencana' => $selesai,
                'lama_sewa'               => $lama,
                'harga_per_hari'          => $k->harga_sewa_per_hari,
                'denda_per_hari'          => $k->denda_per_hari,
                'dengan_sopir'            => $sopir,
                'biaya_sopir_per_hari'    => $sopirHarian,
                'total_biaya'             => $total,
                'uang_muka'               => min($dp, $total),
                'status'                  => 'berjalan',
            ]);
            $k->update(['status' => 'disewa']);

            return $pm;
        };

        $kembalikan = function (Pemesanan $pm, string $tanggal, string $kondisi = 'baik', int $kerusakan = 0) use ($denda, $admin) {
            $h = $denda->hitung($pm, $tanggal, $kerusakan);
            Pengembalian::create([
                'pemesanan_id'         => $pm->id,
                'user_id'              => $admin->id,
                'tanggal_dikembalikan' => $tanggal,
                'hari_terlambat'       => $h['hari_terlambat'],
                'denda_keterlambatan'  => $h['denda_keterlambatan'],
                'kondisi'              => $kondisi,
                'biaya_kerusakan'      => $h['biaya_kerusakan'],
                'total_denda'          => $h['total_denda'],
                'sisa_pembayaran'      => $h['sisa_pembayaran'],
            ]);
            $pm->update(['status' => 'selesai']);
            $pm->kendaraan->update(['status' => $kondisi === 'rusak_berat' ? 'perawatan' : 'tersedia']);
        };

        $d = fn (int $hari) => today()->addDays($hari)->toDateString();

        // Selesai, tepat waktu
        $kembalikan($buat($kendaraan[0], $pelanggan[0], $d(-20), $d(-17), false, 500000), $d(-17));
        // Selesai, terlambat 2 hari
        $kembalikan($buat($kendaraan[1], $pelanggan[1], $d(-15), $d(-12), true, 1000000), $d(-10));
        // Selesai, terlambat 1 hari + rusak ringan
        $kembalikan($buat($kendaraan[6], $pelanggan[2], $d(-9), $d(-6), true, 2000000), $d(-5), 'rusak_ringan', 750000);
        // Selesai, tepat waktu (motor)
        $kembalikan($buat($kendaraan[9], $pelanggan[3], $d(-7), $d(-4), false, 100000), $d(-4));
        // Berjalan & sudah terlambat
        $buat($kendaraan[2], $pelanggan[4], $d(-6), $d(-2), false, 2000000);
        // Berjalan, jatuh tempo hari ini
        $buat($kendaraan[4], $pelanggan[0], $d(-2), $d(0), false, 300000);
        // Berjalan, masih dalam masa sewa
        $buat($kendaraan[8], $pelanggan[1], $d(-1), $d(3), true, 5000000);

        // Pesanan online dari portal, menunggu konfirmasi petugas (kendaraan belum dipegang)
        $fortuner = $kendaraan[3];
        Pemesanan::create([
            'kode_pemesanan'          => 'PSN-' . today()->format('Ymd') . '-9001',
            'pelanggan_id'            => $pelanggan[0]->id,
            'kendaraan_id'            => $fortuner->id,
            'tanggal_sewa'            => $d(2),
            'tanggal_kembali_rencana' => $d(5),
            'lama_sewa'               => 3,
            'harga_per_hari'          => $fortuner->harga_sewa_per_hari,
            'denda_per_hari'          => $fortuner->denda_per_hari,
            'total_biaya'             => 3 * $fortuner->harga_sewa_per_hari,
            'status'                  => 'menunggu',
            'sumber'                  => 'online',
            'catatan'                 => 'Untuk perjalanan keluarga ke Danau Sentani, jemput di rumah jam 07.00.',
        ]);
    }
}
