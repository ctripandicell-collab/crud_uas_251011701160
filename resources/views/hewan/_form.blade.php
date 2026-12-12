@php($isEdit = isset($hewan))
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Hewan</label>
        <input type="text" name="nama_hewan" value="{{ old('nama_hewan', $hewan->nama_hewan ?? '') }}"
               class="form-control @error('nama_hewan') is-invalid @enderror">
        @error('nama_hewan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Jenis</label>
        <select name="jenis" class="form-select @error('jenis') is-invalid @enderror">
            <option value="">-- Pilih Jenis --</option>
            @foreach ($jenisList as $j)
                <option value="{{ $j }}" @selected(old('jenis', $hewan->jenis ?? '') === $j)>{{ $j }}</option>
            @endforeach
        </select>
        @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Usia (tahun)</label>
        <input type="number" min="0" name="usia" value="{{ old('usia', $hewan->usia ?? '') }}"
               class="form-control @error('usia') is-invalid @enderror">
        @error('usia') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Pemilik</label>
        <input type="text" name="pemilik" value="{{ old('pemilik', $hewan->pemilik ?? '') }}"
               class="form-control @error('pemilik') is-invalid @enderror">
        @error('pemilik') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Ras/Spesies</label>
        <input type="text" name="ras_spesies" value="{{ old('ras_spesies', $hewan->ras_spesies ?? '') }}"
               class="form-control @error('ras_spesies') is-invalid @enderror">
        @error('ras_spesies') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Gambar @if($isEdit)<small class="text-muted">(kosongkan jika tidak diganti)</small>@endif</label>
        <input type="file" name="gambar" accept="image/*" id="gambar"
               class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <img id="preview" src="{{ $isEdit ? $hewan->gambar_url : '' }}" alt="Preview"
             class="mt-3 rounded {{ $isEdit ? '' : 'd-none' }}" style="max-height:180px">
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
    <a href="{{ route('hewan.index') }}" class="btn btn-light border">Batal</a>
</div>

@push('scripts')
<script>
    document.getElementById('gambar').addEventListener('change', function () {
        const f = this.files[0];
        const p = document.getElementById('preview');
        if (f) { p.src = URL.createObjectURL(f); p.classList.remove('d-none'); }
    });
</script>
@endpush
