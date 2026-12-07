@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-0">Halo, {{ auth()->user()->name }} 👋</h4>
        <div class="text-muted">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('pengembalian.create') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-return-left me-1"></i> Proses Pengembalian</a>
        <a href="{{ route('pemesanan.create') }}" class="btn btn-gold"><i class="bi bi-plus-lg me-1"></i> Pemesanan Baru</a>
    </div>
</div>

<div class="row g-3 mb-4">
    @php
        $stats = [
            ['Total Armada', $totalKendaraan, 'bi-car-front', '#e3eefa', '#104d8f', route('kendaraan.index')],
            ['Tersedia', $tersedia, 'bi-check2-circle', '#e5f5ea', '#1f7a3e', route('kendaraan.index', ['status' => 'tersedia'])],
            ['Sedang Disewa', $disewa, 'bi-key', '#fdf3dc', '#9a6a06', route('pemesanan.index', ['status' => 'berjalan'])],
            ['Perawatan', $perawatan, 'bi-tools', '#eceeee', '#55606e', route('kendaraan.index', ['status' => 'perawatan'])],
        ];
    @endphp
    @foreach ($stats as $stat)
        @php [$label, $nilai, $icon, $bg, $fg, $url] = $stat; @endphp
        <div class="col-6 col-xl-3">
            <a href="{{ $url }}" class="card stat-card h-100 text-decoration-none text-reset">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background: {{ $bg }}; color: {{ $fg }}"><i class="bi {{ $icon }}"></i></div>
                    <div>
                        <div class="stat-value">{{ $nilai }}</div>
                        <div class="stat-label">{{ $label }}</div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card h-100" style="background: linear-gradient(135deg,#104d8f,#0a3463); color:#fff; border:0">
            <div class="stat-label text-white-50">Pendapatan Sewa · {{ now()->locale('id')->translatedFormat('F Y') }}</div>
            <div class="stat-value money mt-1">{{ rupiah($pendapatanSewa) }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card h-100">
            <div class="stat-label">Denda Diterima · Bulan Ini</div>
            <div class="stat-value money mt-1 text-danger">{{ rupiah($dendaBulanIni) }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card h-100">
            <div class="stat-label">Pemesanan Berjalan</div>
            <div class="stat-value mt-1">{{ $berjalan }} <small class="fs-6 text-muted fw-semibold">transaksi</small></div>
        </div>
    </div>
</div>

@if ($menunggu->isNotEmpty())
<div class="card mb-3" style="border-color:#9ec5fe">
    <div class="card-header d-flex align-items-center" style="background:#eef5ff">
        <i class="bi bi-globe2 text-primary me-2"></i> Pesanan Online Menunggu Konfirmasi
        <span class="badge bg-primary ms-2">{{ $menunggu->count() }}</span>
    </div>
    <div class="list-group list-group-flush">
        @foreach ($menunggu as $p)
            <div class="list-group-item d-flex flex-wrap align-items-center gap-3 py-3">
                <div class="flex-grow-1">
                    <div class="fw-semibold">{{ $p->pelanggan->nama }} <span class="text-muted small">· {{ $p->pelanggan->telepon }}</span></div>
                    <div class="small text-muted">{{ $p->kendaraan->nama_lengkap }} · {{ tgl($p->tanggal_sewa) }} – {{ tgl($p->tanggal_kembali_rencana) }}
                        ({{ $p->lama_sewa }} hari) · dipesan {{ $p->created_at->diffForHumans() }}</div>
                </div>
                <div class="money fw-semibold">{{ rupiah($p->total_biaya) }}</div>
                @if ($p->kendaraan->status !== 'tersedia')
                    <span class="badge bg-warning-subtle text-warning-emphasis">Kendaraan {{ strtolower($p->kendaraan->status_label) }}</span>
                @endif
                <a href="{{ route('pemesanan.show', $p) }}" class="btn btn-sm btn-primary">Tinjau</a>
            </div>
        @endforeach
    </div>
</div>
@endif

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i> Terlambat Dikembalikan
                <span class="badge bg-danger ms-2">{{ $terlambat->count() }}</span>
            </div>
            <div class="list-group list-group-flush">
                @forelse ($terlambat as $p)
                    <div class="list-group-item d-flex align-items-center gap-3 py-3">
                        <div class="flex-grow-1">
                            <div class="fw-semibold">{{ $p->kendaraan->nama_lengkap }} <span class="text-muted small">· {{ $p->kendaraan->plat_nomor }}</span></div>
                            <div class="small text-muted">{{ $p->pelanggan->nama }} · jatuh tempo {{ tgl($p->tanggal_kembali_rencana) }}</div>
                        </div>
                        <div class="text-end">
                            <div class="badge bg-danger-subtle text-danger-emphasis">{{ $p->hari_terlambat_berjalan }} hari</div>
                            <div class="small money text-danger mt-1">± {{ rupiah($p->hari_terlambat_berjalan * $p->denda_per_hari) }}</div>
                        </div>
                        <a href="{{ route('pengembalian.create', ['pemesanan_id' => $p->id]) }}" class="btn btn-sm btn-outline-primary">Proses</a>
                    </div>
                @empty
                    <div class="list-group-item text-center text-muted py-4"><i class="bi bi-emoji-smile me-1"></i> Tidak ada kendaraan terlambat.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-alarm text-warning me-2"></i> Jatuh Tempo Hari Ini</div>
            <div class="list-group list-group-flush">
                @forelse ($jatuhTempo as $p)
                    <div class="list-group-item d-flex align-items-center gap-3 py-3">
                        <div class="flex-grow-1">
                            <div class="fw-semibold">{{ $p->kendaraan->nama_lengkap }} <span class="text-muted small">· {{ $p->kendaraan->plat_nomor }}</span></div>
                            <div class="small text-muted">{{ $p->pelanggan->nama }} · {{ $p->pelanggan->telepon }}</div>
                        </div>
                        <a href="{{ route('pengembalian.create', ['pemesanan_id' => $p->id]) }}" class="btn btn-sm btn-outline-primary">Proses</a>
                    </div>
                @empty
                    <div class="list-group-item text-center text-muted py-4">Tidak ada yang jatuh tempo hari ini.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex">Pemesanan Terbaru
                <a href="{{ route('pemesanan.index') }}" class="ms-auto small fw-semibold">Lihat semua →</a></div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Kode</th><th>Pelanggan</th><th>Kendaraan</th><th>Periode</th><th class="text-end">Total</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($terbaru as $p)
                        <tr onclick="location='{{ route('pemesanan.show', $p) }}'" style="cursor:pointer">
                            <td class="fw-semibold">{{ $p->kode_pemesanan }}</td>
                            <td>{{ $p->pelanggan->nama }}</td>
                            <td>{{ $p->kendaraan->nama_lengkap }}</td>
                            <td class="small">{{ tgl($p->tanggal_sewa) }} – {{ tgl($p->tanggal_kembali_rencana) }}</td>
                            <td class="text-end money">{{ rupiah($p->total_biaya) }}</td>
                            <td><span class="badge bg-{{ $p->status_badge }}">{{ $p->terlambat ? 'Terlambat' : $p->status_label }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pemesanan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
