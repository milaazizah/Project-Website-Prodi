@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <div class="d-flex align-items-start gap-2">
            <i class="bi bi-exclamation-triangle-fill fs-5 mt-1 flex-shrink-0" aria-hidden="true"></i>
            <div>
                <div class="fw-semibold">Periksa kembali isian Anda:</div>
                <ul class="mb-0 small mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="card border shadow-sm bg-white">
    <div class="card-body p-4">
        <div class="row g-3 mb-3">
            <div class="col-md-8">
                <label for="juduls" class="form-label fw-semibold text-dark">
                    Judul Berita <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-secondary">
                        <i class="bi bi-type" aria-hidden="true"></i>
                    </span>
                    <input type="text" id="juduls" name="juduls" required maxlength="255"
                        class="form-control @error('juduls') is-invalid @enderror"
                        value="{{ old('juduls', $berita->juduls ?? '') }}"
                        placeholder="Masukkan judul berita atau kegiatan...">
                    @error('juduls')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-md-4">
                <label for="kategori" class="form-label fw-semibold text-dark">
                    Kategori <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-secondary">
                        <i class="bi bi-tag" aria-hidden="true"></i>
                    </span>
                    <select id="kategori" name="kategori" required
                        class="form-select @error('kategori') is-invalid @enderror">
                        <option value="">Pilih kategori...</option>
                        @foreach ($daftarKategori as $kat)
                            <option value="{{ $kat }}" @selected(old('kategori', $berita->kategori ?? '') === $kat)>
                                {{ $kat }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="mb-4">
            <label for="konten" class="form-label fw-semibold text-dark">
                Isi Konten Berita <span class="text-danger">*</span>
            </label>
            <textarea id="konten" name="konten" rows="8" required
                class="form-control @error('konten') is-invalid @enderror" placeholder="Tuliskan isi berita lengkap di sini...">{{ old('konten', $berita->konten ?? '') }}</textarea>
            <div class="d-flex justify-content-between align-items-center mt-1">
                @error('konten')
                    <div class="invalid-feedback d-block mt-0">{{ $message }}</div>
                @else
                    <div class="form-text mt-0">Gunakan paragraf yang jelas dan informatif.</div>
                @enderror
                <span class="form-text mt-0" id="jumlahKarakter">0 karakter</span>
            </div>
        </div>

        <div class="mb-4">
            <label for="gambar" class="form-label fw-semibold text-dark">
                Foto / Gambar Utama <span
                    class="badge text-bg-light border text-secondary fw-normal ms-1">Opsional</span>
            </label>

            <div class="p-3 border rounded-3 bg-light d-flex flex-column flex-sm-row gap-3 align-items-sm-center">
                <div class="d-flex align-items-center justify-content-center rounded-3 bg-white border overflow-hidden flex-shrink-0"
                    style="width: 112px; height: 84px;" id="previewBox">
                    @if (!empty($berita->gambar))
                        <img src="{{ asset('storage/' . $berita->gambar) }}" alt="Gambar saat ini" id="previewImg"
                            class="w-100 h-100 object-fit-cover">
                    @else
                        <img src="" alt="Pratinjau gambar" id="previewImg" class="w-100 h-100 object-fit-cover"
                            hidden>
                        <span id="previewKosong" class="text-secondary fs-4">
                            <i class="bi bi-image" aria-hidden="true"></i>
                        </span>
                    @endif
                </div>

                <div class="flex-grow-1 w-100">
                    <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png"
                        class="form-control bg-white @error('gambar') is-invalid @enderror">
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text mb-0">
                        Format JPG atau PNG, maksimal 2 MB.
                        @if (!empty($berita->gambar))
                            Biarkan kosong jika tidak ingin mengganti gambar.
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 border-top pt-3 mt-4">
            <a href="{{ route('admin.berita.index') }}" class="btn btn-outline-secondary px-4">
                <i class="bi bi-x-lg me-1" aria-hidden="true"></i>Batal
            </a>
            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                <i class="bi bi-check-lg me-1" aria-hidden="true"></i>{{ $tombol ?? 'Simpan' }}
            </button>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputGambar = document.getElementById('gambar');
            const img = document.getElementById('previewImg');
            const kosong = document.getElementById('previewKosong');
            const konten = document.getElementById('konten');
            const jumlahKarakter = document.getElementById('jumlahKarakter');

            if (inputGambar && img) {
                inputGambar.addEventListener('change', function() {
                    const file = this.files[0];
                    if (!file) return;
                    img.src = URL.createObjectURL(file);
                    img.hidden = false;
                    if (kosong) kosong.hidden = true;
                });
            }

            if (konten && jumlahKarakter) {
                const perbaruiJumlah = function() {
                    jumlahKarakter.textContent = konten.value.length.toLocaleString('id-ID') + ' karakter';
                };
                perbaruiJumlah();
                konten.addEventListener('input', perbaruiJumlah);
            }
        });
    </script>
@endpush
