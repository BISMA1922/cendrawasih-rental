@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
<div class="card mb-3 no-print">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-sm-6 col-md-3">
                <label class="form-label">Dari tanggal</label>
                <input type="date" name="dari" value="{{ $dari }}" class="form-control">
            </div>
            <div class="col-sm-6 col-md-3">
                <label class="form-label">Sampai tanggal</label>
                <input type="date" name="sampai" value="{{ $sampai }}" class="form-control">
            </div>
            <div class="col-sm-6 col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    @foreach (\App\Models\Pemesanan::STATUS as $k => $v)
                        <option value="{{ $k }}" @selected($status === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-md-4 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1"><i class="bi bi-funnel me-1"></i> Tampilkan</button>
                <a href="{{ route('laporan.export', ['dari' => $dari, 'sampai' => $sampai, 'status' => $status]) }}" class="btn btn-success flex-grow-1">
                    <i class="bi bi-file-earmark-excel me-1"></i> Export Excel</a>
                <button type="button" onclick="window.print()" class="btn btn-light" title="Cetak"><i class="bi bi-printer"></i></button>
            </div>
        </form>
        <div class="d-flex flex-wrap gap-2 mt-2 small">
            <span class="text-muted">Cepat:</span>
            <a href="{{ route('laporan.index', ['dari' => today()->toDateString(), 'sampai' => today()->toDateString()]) }}">Hari ini</a> ·
            <a href="{{ route('laporan.index', ['dari' => now()->startOfWeek()->toDateString(), 'sampai' => now()->endOfWeek()->toDateString()]) }}">Minggu ini</a> ·
            <a href="{{ route('laporan.index') }}">Bulan ini</a> ·
            <a href="{{ route('laporan.index', ['dari' => now()->subMonthNoOverflow()->startOfMonth()->toDateString(), 'sampai' => now()->subMonthNoOverflow()->endOfMonth()->toDateString()]) }}">Bulan lalu</a> ·
            <a href="{{ route('laporan.index', ['dari' => now()->startOfYear()->toDateString(), 'sampai' => now()->endOfYear()->toDateString()]) }}">Tahun ini</a>
        </div>
    </div>
</div>

<div class="d-none d-print-block text-center mb-3">
    <h4 class="fw-bold mb-0">{{ config('rental.nama') }}</h4>
    <div>Laporan Transaksi Rental · {{ tgl($dari, 'd F Y') }} s/d {{ tgl($sampai, 'd F Y') }}</div>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="stat-label">Jumlah Transaksi</div>
            <div class="stat-value">{{ $ringkasan['jumlah_transaksi'] }}</div>
            <div class="small text-muted">{{ $ringkasan['selesai'] }} selesai · {{ $ringkasan['berjalan'] }} berjalan · {{ $ringkasan['menunggu'] }} menunggu · {{ $ringkasan['dibatalkan'] + $ringkasan['ditolak'] }} batal/tolak</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="stat-label">Pendapatan Sewa</div>
            <div class="stat-value money fs-4">{{ rupiah($ringkasan['pendapatan_sewa']) }}</div>
            <div class="small text-muted">{{ $ringkasan['total_hari_sewa'] }} hari sewa</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="stat-label">Total Denda</div>
            <div class="stat-value money fs-4 text-danger">{{ rupiah($ringkasan['total_denda']) }}</div>
            <div class="small text-muted">{{ $ringkasan['jumlah_terlambat'] }} transaksi terlambat</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100" style="background: linear-gradient(135deg,#104d8f,#0a3463); color:#fff; border:0">
            <div class="stat-label text-white-50">Total Pendapatan</div>
            <div class="stat-value money fs-4">{{ rupiah($ringkasan['total_pendapatan']) }}</div>
            <div class="small text-white-50">sewa + denda</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-xl-9">
        <div class="card">
            <div class="card-header">Rincian Transaksi · {{ tgl($dari) }} – {{ tgl($sampai) }}</div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead><tr><th>No</th><th>Kode</th><th>Tgl Sewa</th><th>Pelanggan</th><th>Kendaraan</th><th class="text-center">Hari</th>
                        <th class="text-end">Biaya Sewa</th><th class="text-center">Telat</th><th class="text-end">Denda</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($data as $i => $p)
                        <tr class="{{ $p->dihitung ? '' : 'text-muted' }}">
                            <td>{{ $i + 1 }}</td>
                            <td><a href="{{ route('pemesanan.show', $p) }}" class="fw-semibold">{{ $p->kode_pemesanan }}</a></td>
                            <td class="small">{{ tgl($p->tanggal_sewa) }}</td>
                            <td>{{ $p->pelanggan->nama }}</td>
                            <td class="small">{{ $p->kendaraan->nama_lengkap }}<br><span class="text-muted">{{ $p->kendaraan->plat_nomor }}</span></td>
                            <td class="text-center">{{ $p->lama_sewa }}</td>
                            <td class="text-end money">{{ $p->dihitung ? rupiah($p->total_biaya) : '-' }}</td>
                            <td class="text-center">{{ $p->pengembalian?->hari_terlambat ?: '-' }}</td>
                            <td class="text-end money {{ ($p->pengembalian?->total_denda ?? 0) > 0 ? 'text-danger' : '' }}">{{ rupiah($p->pengembalian?->total_denda ?? 0) }}</td>
                            <td><span class="badge bg-{{ $p->status_badge }}">{{ $p->terlambat ? 'Terlambat' : $p->status_label }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="text-center text-muted py-5">Tidak ada transaksi pada periode ini.</td></tr>
                    @endforelse
                    </tbody>
                    @if ($data->isNotEmpty())
                        <tfoot>
                            <tr class="fw-bold" style="background: var(--cw-gold-soft)">
                                <td colspan="5" class="text-center">TOTAL</td>
                                <td class="text-center">{{ $ringkasan['total_hari_sewa'] }}</td>
                                <td class="text-end money">{{ rupiah($ringkasan['pendapatan_sewa']) }}</td>
                                <td></td>
                                <td class="text-end money text-danger">{{ rupiah($ringkasan['total_denda']) }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <div class="col-xl-3">
        <div class="card">
            <div class="card-header">Rekap per Jenis</div>
            <ul class="list-group list-group-flush">
                @forelse ($perJenis as $j)
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <span class="fw-semibold">{{ $j['jenis'] }}</span>
                            <span class="badge text-bg-light border">{{ $j['transaksi'] }} trx</span>
                        </div>
                        <div class="small text-muted d-flex justify-content-between mt-1">
                            <span>Sewa</span><span class="money">{{ rupiah($j['pendapatan']) }}</span>
                        </div>
                        <div class="small text-muted d-flex justify-content-between">
                            <span>Denda</span><span class="money text-danger">{{ rupiah($j['denda']) }}</span>
                        </div>
                    </li>
                @empty
                    <li class="list-group-item text-muted small">Tidak ada data.</li>
                @endforelse
            </ul>
        </div>
        <div class="card mt-3">
            <div class="card-body small">
                <div class="d-flex justify-content-between"><span class="text-muted">Denda keterlambatan</span><span class="money">{{ rupiah($ringkasan['denda_keterlambatan']) }}</span></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Biaya kerusakan</span><span class="money">{{ rupiah($ringkasan['biaya_kerusakan']) }}</span></div>
            </div>
        </div>
    </div>
</div>
@endsection
