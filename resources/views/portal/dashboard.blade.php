@extends('layouts.portal')
@section('title', 'Pesanan Saya')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-0">Halo, {{ $pelanggan->nama }}</h3>
        <div class="text-muted">Pantau status pesanan dan tagihan Anda di sini.</div>
    </div>
    <a href="{{ route('portal.pesan') }}" class="btn btn-gold px-4"><i class="bi bi-calendar-plus me-1"></i> Pesan Kendaraan</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-4">
        <div class="card h-100"><div class="card-body">
            <div class="text-muted small">Pesanan aktif</div>
            <div class="fs-3 fw-bold">{{ $aktif }}</div>
            <div class="small text-muted">menunggu konfirmasi / sedang disewa</div>
        </div></div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card h-100"><div class="card-body">
            <div class="text-muted small">Sewa selesai</div>
            <div class="fs-3 fw-bold">{{ $selesai }}</div>
            <div class="small text-muted">terima kasih telah menyewa</div>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100" style="background: var(--cw-gold-soft); border-color: #bcdcf3"><div class="card-body small">
            <div class="fw-bold mb-1"><i class="bi bi-info-circle me-1"></i> Perlu diketahui</div>
            Pesanan online akan dikonfirmasi petugas. Pengembalian melewati tanggal rencana dikenakan
            denda per hari sesuai tarif kendaraan.
        </div></div>
    </div>
</div>

<div class="card">
    <div class="card-header">Riwayat Pesanan</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Kode</th><th>Kendaraan</th><th>Periode</th><th class="text-end">Total Sewa</th><th class="text-end">Denda</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($pesanan as $p)
                <tr>
                    <td class="fw-semibold">{{ $p->kode_pemesanan }}</td>
                    <td>{{ $p->kendaraan->nama_lengkap }}<div class="small text-muted">{{ $p->kendaraan->jenis }}</div></td>
                    <td class="small">{{ tgl($p->tanggal_sewa) }} – {{ tgl($p->tanggal_kembali_rencana) }}<div class="text-muted">{{ $p->lama_sewa }} hari</div></td>
                    <td class="text-end money">{{ rupiah($p->total_biaya) }}</td>
                    <td class="text-end money {{ ($p->pengembalian?->total_denda ?? 0) > 0 ? 'text-danger' : 'text-muted' }}">
                        {{ $p->pengembalian ? rupiah($p->pengembalian->total_denda) : '-' }}
                    </td>
                    <td><span class="badge bg-{{ $p->status_badge }}">{{ $p->terlambat ? 'Terlambat ' . $p->hari_terlambat_berjalan . ' hr' : $p->status_label }}</span></td>
                    <td class="text-end"><a href="{{ route('portal.pesanan.show', $p) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-5">
                    Anda belum punya pesanan. <a href="{{ route('beranda') }}#armada" class="fw-semibold">Lihat armada</a>
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($pesanan->hasPages())
        <div class="card-footer bg-white">{{ $pesanan->links() }}</div>
    @endif
</div>
@endsection
