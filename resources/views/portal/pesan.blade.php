@extends('layouts.portal')
@section('title', 'Pesan Kendaraan')

@section('content')
<h3 class="fw-bold mb-3">Pesan Kendaraan</h3>

<form method="POST" action="{{ route('portal.pesan.store') }}">
    @csrf
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Kendaraan</label>
                            <select name="kendaraan_id" id="kendaraan" class="form-select @error('kendaraan_id') is-invalid @enderror" required>
                                <option value="">— Pilih kendaraan —</option>
                                @foreach ($kendaraan->groupBy('jenis') as $jenis => $items)
                                    <optgroup label="{{ $jenis }}">
                                        @foreach ($items as $k)
                                            <option value="{{ $k->id }}" data-harga="{{ $k->harga_sewa_per_hari }}" data-denda="{{ $k->denda_per_hari }}"
                                                    @selected(old('kendaraan_id', $pilihKendaraan) == $k->id)>
                                                {{ $k->nama_lengkap }} · {{ $k->kapasitas }} org · {{ $k->transmisi }} · {{ rupiah($k->harga_sewa_per_hari) }}/hari
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('kendaraan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            @if ($kendaraan->isEmpty())
                                <div class="form-text text-danger">Maaf, semua kendaraan sedang disewa. Silakan hubungi kami di {{ config('rental.telepon') }}.</div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Ambil</label>
                            <input type="date" name="tanggal_sewa" id="tglSewa" min="{{ today()->toDateString() }}"
                                   class="form-control @error('tanggal_sewa') is-invalid @enderror"
                                   value="{{ old('tanggal_sewa', today()->toDateString()) }}" required>
                            @error('tanggal_sewa') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Kembali</label>
                            <input type="date" name="tanggal_kembali_rencana" id="tglKembali"
                                   class="form-control @error('tanggal_kembali_rencana') is-invalid @enderror"
                                   value="{{ old('tanggal_kembali_rencana', today()->addDay()->toDateString()) }}" required>
                            @error('tanggal_kembali_rencana') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="dengan_sopir" value="1" id="sopir" @checked(old('dengan_sopir'))>
                                <label class="form-check-label" for="sopir">Pakai sopir <span class="text-muted">(+{{ rupiah($biayaSopir) }}/hari)</span></label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Catatan untuk petugas</label>
                            <textarea name="catatan" rows="3" class="form-control" placeholder="Tujuan perjalanan, alamat jemput, jam ambil, dll.">{{ old('catatan') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card position-sticky" style="top: 16px">
                <div class="card-header">Rincian Biaya</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-7 fw-normal text-muted">Lama sewa</dt><dd class="col-5 text-end fw-semibold" id="eLama">-</dd>
                        <dt class="col-7 fw-normal text-muted">Sewa / hari</dt><dd class="col-5 text-end money" id="eHarga">-</dd>
                        <dt class="col-7 fw-normal text-muted">Sopir / hari</dt><dd class="col-5 text-end money" id="eSopir">-</dd>
                    </dl>
                    <hr>
                    <div class="d-flex justify-content-between align-items-baseline">
                        <span class="fw-semibold">Estimasi total</span>
                        <span class="fs-4 fw-bold text-teal money" id="eTotal">Rp 0</span>
                    </div>
                    <div class="alert alert-warning small mt-3 mb-0 py-2" id="eDenda" style="display:none"></div>
                    <button class="btn btn-gold w-100 mt-3 py-2" @disabled($kendaraan->isEmpty())><i class="bi bi-send me-1"></i> Kirim Pesanan</button>
                    <p class="small text-muted mt-2 mb-0">Pesanan belum mengikat sampai dikonfirmasi petugas. Pembayaran dilakukan saat pengambilan kendaraan.</p>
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
        let lama = Math.round((new Date($('tglKembali').value) - new Date($('tglSewa').value)) / 86400000);
        const valid = !isNaN(lama) && lama >= 1;
        lama = valid ? lama : 0;
        const sopir = $('sopir').checked ? biayaSopir : 0;

        $('eLama').textContent  = valid ? lama + ' hari' : 'Tanggal tidak valid';
        $('eHarga').textContent = rupiah(harga);
        $('eSopir').textContent = rupiah(sopir);
        $('eTotal').textContent = rupiah(lama * (harga + sopir));

        const info = $('eDenda');
        info.style.display = denda > 0 ? '' : 'none';
        info.innerHTML = '<i class="bi bi-info-circle me-1"></i> Denda keterlambatan <b>' + rupiah(denda) + '</b> per hari bila kendaraan dikembalikan lewat dari tanggal kembali.';
    }

    $('tglSewa').addEventListener('change', () => {
        $('tglKembali').min = $('tglSewa').value;
        hitung();
    });
    ['kendaraan', 'tglKembali', 'sopir'].forEach(id => $(id).addEventListener('change', hitung));
    hitung();
})();
</script>
@endpush
