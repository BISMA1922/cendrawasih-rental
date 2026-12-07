@extends('layouts.app')
@section('title', 'Detail Kendaraan')

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            @if ($kendaraan->foto)
                <img src="{{ asset('storage/' . $kendaraan->foto) }}" class="card-img-top" style="height:200px;object-fit:cover;border-radius:14px 14px 0 0" alt="">
            @else
                <div class="d-grid bg-light text-muted" style="height:160px;place-items:center;border-radius:14px 14px 0 0;font-size:3rem"><i class="bi bi-car-front"></i></div>
            @endif
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="fw-bold mb-0">{{ $kendaraan->nama_lengkap }}</h5>
                        <div class="text-muted">{{ $kendaraan->kode_kendaraan }} · {{ $kendaraan->jenis }}</div>
                    </div>
                    <span class="badge bg-{{ $kendaraan->status_badge }}">{{ $kendaraan->status_label }}</span>
                </div>
                <dl class="row small mt-3 mb-0">
                    <dt class="col-6 text-muted fw-normal">Plat nomor</dt><dd class="col-6 fw-semibold">{{ $kendaraan->plat_nomor }}</dd>
                    <dt class="col-6 text-muted fw-normal">Tahun / Warna</dt><dd class="col-6">{{ $kendaraan->tahun }} / {{ $kendaraan->warna ?: '-' }}</dd>
                    <dt class="col-6 text-muted fw-normal">Kapasitas</dt><dd class="col-6">{{ $kendaraan->kapasitas }} orang</dd>
                    <dt class="col-6 text-muted fw-normal">Transmisi</dt><dd class="col-6">{{ $kendaraan->transmisi }}</dd>
                    <dt class="col-6 text-muted fw-normal">Bahan bakar</dt><dd class="col-6">{{ $kendaraan->bahan_bakar }}</dd>
                    <dt class="col-6 text-muted fw-normal">Sewa / hari</dt><dd class="col-6 money fw-semibold">{{ rupiah($kendaraan->harga_sewa_per_hari) }}</dd>
                    <dt class="col-6 text-muted fw-normal">Denda / hari</dt><dd class="col-6 money text-danger fw-semibold">{{ rupiah($kendaraan->denda_per_hari) }}</dd>
                </dl>
                @if ($kendaraan->keterangan)
                    <p class="small text-muted mt-2 mb-0">{{ $kendaraan->keterangan }}</p>
                @endif
                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('kendaraan.edit', $kendaraan) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i> Ubah</a>
                    @if ($kendaraan->status === 'tersedia')
                        <a href="{{ route('pemesanan.create', ['kendaraan_id' => $kendaraan->id]) }}" class="btn btn-sm btn-gold"><i class="bi bi-calendar-plus"></i> Sewakan</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Riwayat Penyewaan</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Kode</th><th>Pelanggan</th><th>Periode</th><th class="text-end">Biaya</th><th class="text-end">Denda</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($riwayat as $p)
                        <tr>
                            <td><a href="{{ route('pemesanan.show', $p) }}" class="fw-semibold">{{ $p->kode_pemesanan }}</a></td>
                            <td>{{ $p->pelanggan->nama }}</td>
                            <td class="small">{{ tgl($p->tanggal_sewa) }} – {{ tgl($p->tanggal_kembali_rencana) }}</td>
                            <td class="text-end money">{{ rupiah($p->total_biaya) }}</td>
                            <td class="text-end money {{ ($p->pengembalian?->total_denda ?? 0) > 0 ? 'text-danger' : 'text-muted' }}">{{ rupiah($p->pengembalian?->total_denda ?? 0) }}</td>
                            <td><span class="badge bg-{{ $p->status_badge }}">{{ $p->terlambat ? 'Terlambat' : $p->status_label }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum pernah disewa.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if ($riwayat->hasPages())
                <div class="card-footer bg-white">{{ $riwayat->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
