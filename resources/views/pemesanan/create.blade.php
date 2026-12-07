@extends('layouts.app')
@section('title', 'Pemesanan Baru')

@section('content')
<form method="POST" action="{{ route('pemesanan.store') }}" id="formPesan">
    @csrf
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">Data Pemesanan</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label d-flex">Pelanggan
                                <a href="{{ route('pelanggan.create', ['kembali' => 'pemesanan']) }}" class="ms-auto small fw-semibold">+ Pelanggan baru</a></label>
                            <select name="pelanggan_id" class="form-select @error('pelanggan_id') is-invalid @enderror" required>
                                <option value="">— Pilih pelanggan —</option>
                                @foreach ($pelanggan as $p)
                                    <option value="{{ $p->id }}" @selected(old('pelanggan_id', $pilihPelanggan) == $p->id)>{{ $p->nama }} · {{ $p->telepon }} · NIK {{ $p->nik }}</option>
                                @endforeach
                            </select>
                            @error('pelanggan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Kendaraan <span class="text-muted fw-normal">(hanya yang berstatus tersedia)</span></label>
                            <select name="kendaraan_id" id="kendaraan" class="form-select @error('kendaraan_id') is-invalid @enderror" required>
                                <option value="">— Pilih kendaraan —</option>
                                @foreach ($kendaraan->groupBy('jenis') as $jenis => $items)
                                    <optgroup label="{{ $jenis }}">
                                        @foreach ($items as $k)
                                            <option value="{{ $k->id }}" data-harga="{{ $k->harga_sewa_per_hari }}" data-denda="{{ $k->denda_per_hari }}"
                                                    @selected(old('kendaraan_id', $pilihKendaraan) == $k->id)>
                                                {{ $k->nama_lengkap }} · {{ $k->plat_nomor }} · {{ rupiah($k->harga_sewa_per_hari) }}/hari
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('kendaraan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            @if ($kendaraan->isEmpty())
                                <div class="form-text text-danger">Tidak ada kendaraan yang tersedia saat ini.</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tanggal Sewa</label>
                            <input type="date" name="tanggal_sewa" id="tglSewa" class="form-control @error('tanggal_sewa') is-invalid @enderror"
                                   value="{{ old('tanggal_sewa', today()->toDateString()) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Kembali (Rencana)</label>
                            <input type="date" name="tanggal_kembali_rencana" id="tglKembali" class="form-control @error('tanggal_kembali_rencana') is-invalid @enderror"
                                   value="{{ old('tanggal_kembali_rencana', today()->addDay()->toDateString()) }}" required>
                            @error('tanggal_kembali_rencana') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <div class="form-check form-switch mt-md-4">
                                <input class="form-check-input" type="checkbox" name="dengan_sopir" value="1" id="sopir" @checked(old('dengan_sopir'))>
                                <label class="form-check-label" for="sopir">Dengan sopir <span class="text-muted">(+{{ rupiah($biayaSopir) }}/hari)</span></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Uang Muka / DP (Rp)</label>
                            <input type="number" name="uang_muka" id="dp" min="0" step="1000" class="form-control" value="{{ old('uang_muka', 0) }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Catatan <span class="text-muted fw-normal">(tujuan, titik jemput, dll.)</span></label>
                            <textarea name="catatan" rows="2" class="form-control">{{ old('catatan') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card position-sticky" style="top: 80px">
                <div class="card-header">Estimasi Biaya</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-7 fw-normal text-muted">Lama sewa</dt><dd class="col-5 text-end fw-semibold" id="eLama">-</dd>
                        <dt class="col-7 fw-normal text-muted">Sewa / hari</dt><dd class="col-5 text-end money" id="eHarga">-</dd>
                        <dt class="col-7 fw-normal text-muted">Sopir / hari</dt><dd class="col-5 text-end money" id="eSopir">-</dd>
                        <dt class="col-7 fw-normal text-muted">Uang muka</dt><dd class="col-5 text-end money" id="eDp">-</dd>
                    </dl>
                    <hr>
                    <div class="d-flex justify-content-between align-items-baseline">
                        <span class="fw-semibold">Total biaya</span>
                        <span class="fs-4 fw-bold text-teal money" id="eTotal">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between small text-muted mt-1">
                        <span>Sisa dibayar saat kembali</span><span class="money" id="eSisa">Rp 0</span>
                    </div>
                    <div class="alert alert-warning small mt-3 mb-0 py-2" id="eDenda" style="display:none"></div>
                    <button class="btn btn-gold w-100 mt-3 py-2"><i class="bi bi-check2-circle me-1"></i> Simpan Pemesanan</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
(() => {
    const biayaSopir = {{ (int) $biayaSopir }};
    const $ = id => document.getElementById(id);

    function hitung() {
        const opt   = $('kendaraan').selectedOptions[0];
        const harga = Number(opt?.dataset.harga || 0);
        const denda = Number(opt?.dataset.denda || 0);
        const t1 = new Date($('tglSewa').value), t2 = new Date($('tglKembali').value);
        let lama = Math.round((t2 - t1) / 86400000);
        const valid = !isNaN(lama) && lama >= 1;
        lama = valid ? lama : 0;

        const sopir = $('sopir').checked ? biayaSopir : 0;
        const total = lama * (harga + sopir);
        const dp    = Math.min(Number($('dp').value || 0), total);

        $('eLama').textContent  = valid ? lama + ' hari' : 'Tanggal tidak valid';
        $('eHarga').textContent = rupiah(harga);
        $('eSopir').textContent = rupiah(sopir);
        $('eDp').textContent    = rupiah(dp);
        $('eTotal').textContent = rupiah(total);
        $('eSisa').textContent  = rupiah(total - dp);

        const info = $('eDenda');
        if (denda > 0) {
            info.style.display = '';
            info.innerHTML = '<i class="bi bi-info-circle me-1"></i> Denda keterlambatan <b>' + rupiah(denda) + '</b> per hari bila kendaraan dikembalikan melewati tanggal rencana.';
        } else {
            info.style.display = 'none';
        }
    }

    ['kendaraan', 'tglSewa', 'tglKembali', 'sopir', 'dp'].forEach(id => {
        $(id).addEventListener('input', hitung);
        $(id).addEventListener('change', hitung);
    });
    hitung();
})();
</script>
@endpush
