@extends('layouts.app')
@section('title', 'Proses Pengembalian')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col">
                <label class="form-label">Pilih pemesanan yang akan dikembalikan</label>
                <select name="pemesanan_id" class="form-select" onchange="this.form.submit()">
                    <option value="">— {{ $berjalan->count() }} pemesanan sedang berjalan —</option>
                    @foreach ($berjalan as $b)
                        <option value="{{ $b->id }}" @selected($pemesanan?->id === $b->id)>
                            {{ $b->kode_pemesanan }} · {{ $b->pelanggan->nama }} · {{ $b->kendaraan->nama_lengkap }} ({{ $b->kendaraan->plat_nomor }})
                            · kembali {{ tgl($b->tanggal_kembali_rencana) }}{{ $b->terlambat ? ' ⚠ TERLAMBAT' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-outline-secondary">Tampilkan</button></div>
        </form>
    </div>
</div>

@if ($pemesanan)
<form method="POST" action="{{ route('pengembalian.store') }}">
    @csrf
    <input type="hidden" name="pemesanan_id" id="pemesananId" value="{{ $pemesanan->id }}">
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card mb-3">
                <div class="card-header">Ringkasan Pemesanan · {{ $pemesanan->kode_pemesanan }}</div>
                <div class="card-body">
                    <div class="row small g-3">
                        <div class="col-md-6"><span class="text-muted">Pelanggan</span><div class="fw-semibold">{{ $pemesanan->pelanggan->nama }}</div>{{ $pemesanan->pelanggan->telepon }}</div>
                        <div class="col-md-6"><span class="text-muted">Kendaraan</span><div class="fw-semibold">{{ $pemesanan->kendaraan->nama_lengkap }}</div>{{ $pemesanan->kendaraan->plat_nomor }}</div>
                        <div class="col-md-4"><span class="text-muted">Tanggal sewa</span><div class="fw-semibold">{{ tgl($pemesanan->tanggal_sewa) }}</div></div>
                        <div class="col-md-4"><span class="text-muted">Harus kembali</span><div class="fw-semibold {{ $pemesanan->terlambat ? 'text-danger' : '' }}">{{ tgl($pemesanan->tanggal_kembali_rencana) }}</div></div>
                        <div class="col-md-4"><span class="text-muted">Denda / hari</span><div class="fw-semibold text-danger">{{ rupiah($pemesanan->denda_per_hari) }}</div></div>
                        <div class="col-md-4"><span class="text-muted">Total sewa</span><div class="fw-semibold">{{ rupiah($pemesanan->total_biaya) }}</div></div>
                        <div class="col-md-4"><span class="text-muted">Uang muka</span><div class="fw-semibold">{{ rupiah($pemesanan->uang_muka) }}</div></div>
                        <div class="col-md-4"><span class="text-muted">Sisa sewa</span><div class="fw-semibold">{{ rupiah($pemesanan->sisa_sewa) }}</div></div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Data Pengembalian</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Dikembalikan</label>
                            <input type="date" name="tanggal_dikembalikan" id="tglKembali" class="form-control @error('tanggal_dikembalikan') is-invalid @enderror"
                                   value="{{ old('tanggal_dikembalikan', today()->toDateString()) }}"
                                   min="{{ $pemesanan->tanggal_sewa->toDateString() }}" required>
                            @error('tanggal_dikembalikan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kondisi Kendaraan</label>
                            <select name="kondisi" id="kondisi" class="form-select">
                                @foreach (config('rental.kondisi_pengembalian') as $val => $label)
                                    <option value="{{ $val }}" @selected(old('kondisi', 'baik') === $val)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <div class="form-text">"Rusak Berat" otomatis memindahkan kendaraan ke status Perawatan.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Biaya Kerusakan (Rp)</label>
                            <input type="number" name="biaya_kerusakan" id="biayaRusak" min="0" step="1000" class="form-control"
                                   value="{{ old('biaya_kerusakan', 0) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Catatan</label>
                            <textarea name="catatan" rows="2" class="form-control" placeholder="Kondisi BBM, kilometer, kelengkapan, dll.">{{ old('catatan') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card position-sticky" style="top: 80px">
                <div class="card-header d-flex align-items-center">Perhitungan Denda
                    <span class="spinner-border spinner-border-sm text-secondary ms-auto d-none" id="loading"></span></div>
                <div class="card-body">
                    <div class="text-center p-3 rounded-3 mb-3" id="boxTelat">
                        <div class="small text-uppercase fw-semibold" style="letter-spacing:.1em">Keterlambatan</div>
                        <div class="display-6 fw-bold" id="hHari">{{ $preview['hari_terlambat'] }} hari</div>
                    </div>
                    <dl class="row mb-0">
                        <dt class="col-7 fw-normal text-muted">Denda keterlambatan</dt>
                        <dd class="col-5 text-end money" id="hDendaTelat">{{ rupiah($preview['denda_keterlambatan']) }}</dd>
                        <dd class="col-12 small text-muted mt-n2" id="hRumus">{{ $preview['hari_terlambat'] }} hari × {{ rupiah($preview['denda_per_hari']) }}</dd>
                        <dt class="col-7 fw-normal text-muted">Biaya kerusakan</dt>
                        <dd class="col-5 text-end money" id="hRusak">{{ rupiah($preview['biaya_kerusakan']) }}</dd>
                        <dt class="col-7 fw-semibold">Total denda</dt>
                        <dd class="col-5 text-end money fw-bold text-danger" id="hTotalDenda">{{ rupiah($preview['total_denda']) }}</dd>
                        <dt class="col-7 fw-normal text-muted">Sisa sewa</dt>
                        <dd class="col-5 text-end money" id="hSisaSewa">{{ rupiah($preview['sisa_sewa']) }}</dd>
                    </dl>
                    <hr>
                    <div class="d-flex justify-content-between align-items-baseline">
                        <span class="fw-semibold">Harus dibayar</span>
                        <span class="fs-3 fw-bold text-teal money" id="hBayar">{{ rupiah($preview['sisa_pembayaran']) }}</span>
                    </div>
                    <button class="btn btn-gold w-100 mt-3 py-2"><i class="bi bi-check2-circle me-1"></i> Simpan Pengembalian</button>
                </div>
            </div>
        </div>
    </div>
</form>
@elseif ($berjalan->isEmpty())
    <div class="card"><div class="card-body text-center text-muted py-5">
        <i class="bi bi-check2-all fs-1 d-block mb-2"></i> Semua kendaraan sudah dikembalikan.
    </div></div>
@endif
@endsection

@if ($pemesanan)
@push('scripts')
<script>
(() => {
    const url = @json(route('pengembalian.hitung-denda'));
    const $ = id => document.getElementById(id);
    let timer;

    function warnaBox(hari) {
        const box = $('boxTelat');
        box.style.background = hari > 0 ? '#fdecea' : '#e5f5ea';
        box.style.color      = hari > 0 ? '#b42318' : '#1f7a3e';
    }

    async function hitung() {
        if (!$('tglKembali').value) return;
        $('loading').classList.remove('d-none');
        const params = new URLSearchParams({
            pemesanan_id: $('pemesananId').value,
            tanggal_dikembalikan: $('tglKembali').value,
            biaya_kerusakan: $('biayaRusak').value || 0,
        });
        try {
            const res = await fetch(url + '?' + params, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const d = await res.json();
            $('hHari').textContent       = d.hari_terlambat + ' hari';
            $('hDendaTelat').textContent = d.format.denda_keterlambatan;
            $('hRumus').textContent      = d.hari_terlambat + ' hari × ' + d.format.denda_per_hari;
            $('hRusak').textContent      = d.format.biaya_kerusakan;
            $('hTotalDenda').textContent = d.format.total_denda;
            $('hSisaSewa').textContent   = d.format.sisa_sewa;
            $('hBayar').textContent      = d.format.sisa_pembayaran;
            warnaBox(d.hari_terlambat);
        } finally {
            $('loading').classList.add('d-none');
        }
    }

    const tunda = () => { clearTimeout(timer); timer = setTimeout(hitung, 250); };
    ['tglKembali', 'biayaRusak'].forEach(id => $(id).addEventListener('input', tunda));
    warnaBox({{ (int) $preview['hari_terlambat'] }});
    hitung();
})();
</script>
@endpush
@endif
