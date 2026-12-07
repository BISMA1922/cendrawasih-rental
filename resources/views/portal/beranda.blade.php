@extends('layouts.portal')
@section('title', 'Sewa Kendaraan')

@push('styles')
<style>
    .hero { background: radial-gradient(circle at 15% 20%, #1a68b5 0%, #104d8f 45%, #0a3463 100%); color: #fff;
        position: relative; overflow: hidden; }
    .hero::after { content: ""; position: absolute; width: 480px; height: 480px; border-radius: 50%;
        right: -140px; top: -160px; border: 64px solid rgba(27,138,216,.28); }
    .hero h1 { font-weight: 800; letter-spacing: -.03em; line-height: 1.05; }
    .hero h1 span { color: #b6e8fc; }
    .hero p { color: #cfe3f5; max-width: 34rem; }
    .step { display: flex; gap: .75rem; align-items: flex-start; }
    .step b { width: 30px; height: 30px; border-radius: 50%; background: var(--cw-gold); color: #fff;
        display: grid; place-items: center; flex-shrink: 0; font-size: .85rem; }
    .chip { border: 1px solid #d3deea; border-radius: 999px; padding: .38rem .95rem; color: #1b2a3a; text-decoration: none;
        font-weight: 600; font-size: .85rem; background: #fff; }
    .chip.active, .chip:hover { background: var(--cw-teal); border-color: var(--cw-teal); color: #fff; }
    .car-card { transition: transform .15s ease, box-shadow .15s ease; overflow: hidden; }
    .car-card:hover { transform: translateY(-3px); box-shadow: 0 12px 28px rgba(16,77,143,.12); }
    .car-img { height: 170px; object-fit: cover; width: 100%; background: #e6edf5; }
    .car-placeholder { height: 170px; display: grid; place-items: center; font-size: 3.2rem; color: #9fb0c4;
        background: linear-gradient(135deg, #e6edf5, #d9e3ef); }
    .spec { font-size: .8rem; color: #5b6b7e; }
</style>
@endpush

@section('hero')
<section class="hero py-5">
    <div class="container py-lg-4 position-relative" style="z-index:1">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <h1 class="display-5 mb-3">Sewa kendaraan untuk<br>perjalanan Anda, <span>pesan online.</span></h1>
                <p class="mb-4">{{ config('rental.tagline') }}. Pilih armada yang tersedia, tentukan tanggal, dan petugas kami
                    akan mengonfirmasi pesanan Anda.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#armada" class="btn btn-gold btn-lg px-4">Lihat Armada</a>
                    @guest('pelanggan')
                        <a href="{{ route('portal.register') }}" class="btn btn-outline-light btn-lg px-4">Buat Akun</a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-5">
                <div class="p-4 rounded-4" style="background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.12)">
                    <div class="fw-bold mb-3">Cara memesan</div>
                    <div class="step mb-3"><b>1</b><div>Daftar atau masuk ke akun Anda.</div></div>
                    <div class="step mb-3"><b>2</b><div>Pilih kendaraan & tanggal sewa — total biaya langsung terlihat.</div></div>
                    <div class="step"><b>3</b><div>Petugas mengonfirmasi, lalu kendaraan siap Anda ambil.</div></div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')
<div id="armada" class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-3 pt-2">
    <div>
        <h3 class="fw-bold mb-0">Armada Tersedia</h3>
        <div class="text-muted">{{ $kendaraan->count() }} kendaraan siap disewa · sopir tersedia +{{ rupiah($biayaSopir) }}/hari</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('beranda') }}#armada" class="chip {{ request('jenis') ? '' : 'active' }}">Semua</a>
        @foreach (config('rental.jenis_kendaraan') as $j)
            <a href="{{ route('beranda', ['jenis' => $j]) }}#armada" class="chip {{ request('jenis') === $j ? 'active' : '' }}">{{ $j }}</a>
        @endforeach
    </div>
</div>

<div class="row g-3">
    @forelse ($kendaraan as $k)
        <div class="col-sm-6 col-lg-4 col-xl-3">
            <div class="card car-card h-100">
                @if ($k->foto)
                    <img src="{{ asset('storage/' . $k->foto) }}" class="car-img" alt="{{ $k->nama_lengkap }}">
                @else
                    <div class="car-placeholder"><i class="bi {{ $k->jenis === 'Motor' ? 'bi-bicycle' : ($k->jenis === 'Bus' || $k->jenis === 'Minibus' ? 'bi-bus-front' : 'bi-car-front') }}"></i></div>
                @endif
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <span class="badge text-bg-light border">{{ $k->jenis }}</span>
                        <span class="small text-muted">{{ $k->tahun }}</span>
                    </div>
                    <h6 class="fw-bold mb-1">{{ $k->nama_lengkap }}</h6>
                    <div class="spec d-flex flex-wrap gap-3 mb-3">
                        <span><i class="bi bi-people"></i> {{ $k->kapasitas }} org</span>
                        <span><i class="bi bi-gear"></i> {{ $k->transmisi }}</span>
                        <span><i class="bi bi-fuel-pump"></i> {{ $k->bahan_bakar }}</span>
                    </div>
                    <div class="mt-auto d-flex align-items-end justify-content-between">
                        <div>
                            <div class="fs-5 fw-bold text-teal money">{{ rupiah($k->harga_sewa_per_hari) }}</div>
                            <div class="small text-muted">per hari</div>
                        </div>
                        <a href="{{ route('portal.pesan', ['kendaraan_id' => $k->id]) }}" class="btn btn-primary">Pesan</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card"><div class="card-body text-center text-muted py-5">
                <i class="bi bi-car-front fs-1 d-block mb-2"></i>
                Belum ada kendaraan {{ request('jenis') ? 'jenis ' . request('jenis') . ' ' : '' }}yang tersedia saat ini.
                Silakan hubungi kami di {{ config('rental.telepon') }}.
            </div></div>
        </div>
    @endforelse
</div>
@endsection
