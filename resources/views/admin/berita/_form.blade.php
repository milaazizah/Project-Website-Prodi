@if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali isian Anda:</strong>
        <ul class="mb-0 small mt-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label for="juduls" class="form-label fw-semibold text-navy">Judul Berita</label>
    <input type="text" id="juduls" name="juduls" required maxlength="255"
           class="form-control @error('juduls') is-invalid @enderror"
           value="{{ old('juduls', $berita->juduls ?? '') }}"
           placeholder="Masukkan judul berita atau kegiatan...">
    @error('juduls') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="kategori" class="form-label fw-semibold text-navy">Kategori</label>
    <select id="kategori" name="kategori" required class="form-select @error('kategori') is-invalid @enderror">
        <option value="">Pilih kategori...</option>
        @foreach($daftarKategori as $kat)
            <option value="{{ $kat }}" @selected(old('kategori', $berita->kategori ?? '') === $kat)>{{ $kat }}</option>
        @endforeach
    </select>
    @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="konten" class="form-label fw-semibold text-navy">Isi Konten Berita</label>
    <textarea id="konten" name="konten" rows="8" required
              class="form-control @error('konten') is-invalid @enderror"
              placeholder="Tuliskan isi berita lengkap di sini...">{{ old('konten', $berita->konten ?? '') }}</textarea>
    @error('konten') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-4">
    <label for="gambar" class="form-label fw-semibold text-navy">
        Foto / Gambar Utama <span class="text-muted fw-normal">(opsional)</span>
    </label>

    <div class="d-flex flex-column flex-sm-row gap-3 align-items-start">
        <div class="preview-gambar" id="previewBox">
            @if(!empty($berita->gambar))
                <img src="{{ asset('storage/' . $berita->gambar) }}" alt="Gambar saat ini" id="previewImg">
            @else
                <img src="" alt="Pratinjau gambar" id="previewImg" hidden>
                <span id="previewKosong"><i class="bi bi-image" aria-hidden="true"></i></span>
            @endif
        </div>
        <div class="flex-grow-1 w-100">
            <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png"
                   class="form-control @error('gambar') is-invalid @enderror">
            @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">
                Format JPG atau PNG, maksimal 2 MB.
                @if(!empty($berita->gambar)) Biarkan kosong jika tidak ingin mengganti gambar. @endif
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end gap-2 border-top pt-3">
    <a href="{{ route('admin.berita.index') }}" class="btn btn-light border px-4">Batal</a>
    <button type="submit" class="btn btn-ocean px-4 fw-semibold">
        <i class="bi bi-check-lg me-1" aria-hidden="true"></i>{{ $tombol ?? 'Simpan' }}
    </button>
</div>

@push('scripts')
<script>
    // Pratinjau gambar sebelum diunggah
    document.getElementById('gambar').addEventListener('change', function () {
        const file = this.files[0];
        const img = document.getElementById('previewImg');
        const kosong = document.getElementById('previewKosong');
        if (!file) return;
        img.src = URL.createObjectURL(file);
        img.hidden = false;
        if (kosong) kosong.hidden = true;
    });
</script>
@endpush