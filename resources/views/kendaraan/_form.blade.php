@csrf
<div class="row g-3">
    <div class="col-md-3">
        <label class="form-label">Kode Kendaraan</label>
        <input type="text" name="kode_kendaraan" class="form-control @error('kode_kendaraan') is-invalid @enderror"
               value="{{ old('kode_kendaraan', $kendaraan->kode_kendaraan) }}" required>
        @error('kode_kendaraan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label class="form-label">Merk</label>
        <input type="text" name="merk" class="form-control @error('merk') is-invalid @enderror"
               value="{{ old('merk', $kendaraan->merk) }}" placeholder="Toyota" required>
        @error('merk') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label class="form-label">Model / Tipe</label>
        <input type="text" name="model" class="form-control @error('model') is-invalid @enderror"
               value="{{ old('model', $kendaraan->model) }}" placeholder="Avanza 1.5 G" required>
        @error('model') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label class="form-label">Jenis</label>
        <select name="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
            @foreach (config('rental.jenis_kendaraan') as $j)
                <option value="{{ $j }}" @selected(old('jenis', $kendaraan->jenis) === $j)>{{ $j }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label">Plat Nomor</label>
        <input type="text" name="plat_nomor" class="form-control text-uppercase @error('plat_nomor') is-invalid @enderror"
               value="{{ old('plat_nomor', $kendaraan->plat_nomor) }}" placeholder="PA 1234 AB" required>
        @error('plat_nomor') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-2">
        <label class="form-label">Tahun</label>
        <input type="number" name="tahun" class="form-control @error('tahun') is-invalid @enderror"
               value="{{ old('tahun', $kendaraan->tahun) }}" required>
    </div>
    <div class="col-md-2">
        <label class="form-label">Warna</label>
        <input type="text" name="warna" class="form-control" value="{{ old('warna', $kendaraan->warna) }}">
    </div>
    <div class="col-md-2">
        <label class="form-label">Kapasitas (org)</label>
        <input type="number" name="kapasitas" min="1" class="form-control @error('kapasitas') is-invalid @enderror"
               value="{{ old('kapasitas', $kendaraan->kapasitas) }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Status</label>
        @if ($kendaraan->status === 'disewa')
            <input type="hidden" name="status" value="disewa">
            <input type="text" class="form-control" value="Disewa (otomatis)" disabled>
            <div class="form-text">Berubah otomatis saat kendaraan dikembalikan.</div>
        @else
            <select name="status" class="form-select">
                <option value="tersedia" @selected(old('status', $kendaraan->status) === 'tersedia')>Tersedia</option>
                <option value="perawatan" @selected(old('status', $kendaraan->status) === 'perawatan')>Perawatan</option>
            </select>
        @endif
    </div>

    <div class="col-md-3">
        <label class="form-label">Transmisi</label>
        <select name="transmisi" class="form-select">
            @foreach (config('rental.transmisi') as $t)
                <option value="{{ $t }}" @selected(old('transmisi', $kendaraan->transmisi) === $t)>{{ $t }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Bahan Bakar</label>
        <select name="bahan_bakar" class="form-select">
            @foreach (config('rental.bahan_bakar') as $b)
                <option value="{{ $b }}" @selected(old('bahan_bakar', $kendaraan->bahan_bakar) === $b)>{{ $b }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Harga Sewa / Hari (Rp)</label>
        <input type="number" name="harga_sewa_per_hari" min="0" step="1000" class="form-control @error('harga_sewa_per_hari') is-invalid @enderror"
               value="{{ old('harga_sewa_per_hari', $kendaraan->harga_sewa_per_hari) }}" required>
        @error('harga_sewa_per_hari') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label class="form-label">Denda Keterlambatan / Hari (Rp)</label>
        <input type="number" name="denda_per_hari" min="0" step="1000" class="form-control @error('denda_per_hari') is-invalid @enderror"
               value="{{ old('denda_per_hari', $kendaraan->denda_per_hari) }}" required>
        @error('denda_per_hari') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Foto Kendaraan</label>
        <input type="file" name="foto" accept="image/*" class="form-control @error('foto') is-invalid @enderror">
        <div class="form-text">JPG/PNG, maksimal 2 MB.</div>
        @if ($kendaraan->foto)
            <img src="{{ asset('storage/' . $kendaraan->foto) }}" class="rounded mt-2" style="height:80px" alt="">
        @endif
    </div>
    <div class="col-md-6">
        <label class="form-label">Keterangan</label>
        <textarea name="keterangan" rows="3" class="form-control">{{ old('keterangan', $kendaraan->keterangan) }}</textarea>
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Simpan</button>
    <a href="{{ route('kendaraan.index') }}" class="btn btn-light">Batal</a>
</div>
