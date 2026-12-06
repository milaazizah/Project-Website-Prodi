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

<div class="card border shadow-sm bg-white w-100">
    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
        <span class="fw-semibold text-dark">
            <i class="bi bi-person-vcard text-primary me-2" aria-hidden="true"></i>Informasi Profil Dosen
        </span>
        <span class="small text-secondary"><span class="text-danger">*</span> Wajib diisi</span>
    </div>

    <div class="card-body p-4">
        <div class="mb-3">
            <label for="nama" class="form-label fw-semibold text-dark">
                Nama Lengkap<span class="text-danger">*</span>
            </label>
            <div class="input-group">
                <span class="input-group-text bg-light text-secondary">
                    <i class="bi bi-person-badge" aria-hidden="true"></i>
                </span>
                <input type="text" id="nama" name="nama" required maxlength="255"
                    class="form-control @error('nama') is-invalid @enderror"
                    value="{{ old('nama', $dosen->nama ?? '') }}" placeholder="Nama lengkap beserta gelar">
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row g-3 mb-4 pb-2 border-bottom">
            <div class="col-md-6">
                <label for="bidang_keahlian" class="form-label fw-semibold text-dark">
                    Bidang Keahlian <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-secondary">
                        <i class="bi bi-mortarboard" aria-hidden="true"></i>
                    </span>
                    <input type="text" id="bidang_keahlian" name="bidang_keahlian" required maxlength="255"
                        class="form-control @error('bidang_keahlian') is-invalid @enderror"
                        value="{{ old('bidang_keahlian', $dosen->bidang_keahlian ?? '') }}"
                        placeholder="Bidang keahlian">
                    @error('bidang_keahlian')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>


        </div>

        <div class="mb-4">
            <label for="foto" class="form-label fw-semibold text-dark">
                Foto <span class="badge text-bg-light border text-secondary fw-normal ms-1">Opsional</span>
            </label>

            <div class="p-3 border rounded-3 bg-light d-flex flex-column flex-sm-row gap-3 align-items-sm-center">
                <div class="d-flex align-items-center justify-content-center rounded-circle bg-white border shadow-sm overflow-hidden flex-shrink-0"
                    style="width: 84px; height: 84px;" id="previewBox">
                    @if (!empty($dosen))
                        <img src="{{ $dosen->foto_url }}" alt="Foto saat ini" id="previewImg"
                            class="w-100 h-100 object-fit-cover">
                    @else
                        <img src="" alt="Pratinjau foto" id="previewImg" class="w-100 h-100 object-fit-cover"
                            hidden>
                        <span id="previewKosong" class="text-secondary fs-3">
                            <i class="bi bi-person" aria-hidden="true"></i>
                        </span>
                    @endif
                </div>

                <div class="flex-grow-1 w-100">
                    <input type="file" id="foto" name="foto" accept="image/jpeg,image/png"
                        class="form-control bg-white @error('foto') is-invalid @enderror">
                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text mb-0">
                        Format JPG atau PNG, maksimal 2 MB.
                        @if (!empty($dosen?->foto))
                            Biarkan kosong jika tidak ingin mengganti foto.
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 border-top pt-3 mt-4">
            <a href="{{ route('admin.dosen.index') }}" class="btn btn-outline-secondary px-4">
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
            const inputFoto = document.getElementById('foto');
            const img = document.getElementById('previewImg');
            const kosong = document.getElementById('previewKosong');

            if (inputFoto && img) {
                inputFoto.addEventListener('change', function() {
                    const file = this.files[0];
                    if (!file) return;
                    img.src = URL.createObjectURL(file);
                    img.hidden = false;
                    if (kosong) kosong.hidden = true;
                });
            }
        });
    </script>
@endpush
