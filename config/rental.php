<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Identitas Rental
    |--------------------------------------------------------------------------
    | Ubah lewat file .env agar tidak perlu menyentuh kode.
    */
    'nama'    => env('RENTAL_NAMA', 'Cendrawasih Tour N Travel'),
    'tagline' => env('RENTAL_TAGLINE', 'Rental Kendaraan & Perjalanan Wisata'),
    'alamat'  => env('RENTAL_ALAMAT', 'Jl. Cendrawasih No.58, RT.05/RW.05, Cipayung, Ciputat, Kota Tangerang Selatan, Banten 15411.'),
    'telepon' => env('RENTAL_TELEPON', '0821-1433-5025'),
    'email'   => env('RENTAL_EMAIL', 'info@cendrawasihtourntravel.co.id'),

    /*
    |--------------------------------------------------------------------------
    | Tarif
    |--------------------------------------------------------------------------
    */
    // Biaya sopir per hari bila pelanggan memilih "dengan sopir"
    'biaya_sopir_per_hari' => (int) env('RENTAL_BIAYA_SOPIR', 150000),

    /*
    |--------------------------------------------------------------------------
    | Pilihan Master Data
    |--------------------------------------------------------------------------
    */
    'jenis_kendaraan' => ['Mobil', 'Minibus', 'Bus', 'Motor'],

    'transmisi' => ['Manual', 'Matic'],

    'bahan_bakar' => ['Bensin', 'Solar', 'Listrik'],

    'kondisi_pengembalian' => [
        'baik'         => 'Baik',
        'rusak_ringan' => 'Rusak Ringan',
        'rusak_berat'  => 'Rusak Berat',
    ],
];
