@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <div class="d-flex align-items-start gap-2">
            <i class="bi bi-exclamation-triangle-fill fs-5 mt-1 flex-shrink-0" aria-hidden="true"></i>
            <div>
                <div class="fw-semibold">Periksa kembali isian Anda:</div>
                <ul class="mb-0 small mt-1">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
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
            <i class="bi bi-file-earmark-check text-primary me-2" aria-hidden="true"></i>Informasi Dokumen Mutu
        </span>
        <span class="small text-secondary"><span class="text-danger">*</span> Wajib diisi</span>
    </div>

    <div class="card-body p-4">
        <div class="mb-3">
            <label for="judul" class="form-label fw-semibold text-dark">
                Judul Dokumen <span class="text-danger">*</span>
            </label>
            <div class="input-group">
                <span class="input-group-text bg-light text-secondary">
                    <i class="bi bi-file-text" aria-hidden="true"></i>
                </span>
                <input type="text" id="judul" name="judul" required maxlength="255"
                       class="form-control @error('judul') is-invalid @enderror"
                       value="{{ old('judul', $dokumen->judul ?? '') }}"
                       placeholder="Judul dokumen">
                @error('judul')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-8">
                <label for="kategori" class="form-label fw-semibold text-dark">
                    Kategori <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-secondary">
                        <i class="bi bi-folder" aria-hidden="true"></i>
                    </span>
                    <select id="kategori" name="kategori" required
                            class="form-select @error('kategori') is-invalid @enderror">
                        <option value="">Pilih kategori</option>
                        @foreach(\App\Http\Controllers\Admin\DokumenMutuAdminController::KATEGORI as $k)
                            <option value="{{ $k }}" @selected(old('kategori', $dokumen->kategori ?? '') === $k)>
                                {{ $k }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-md-4">
                <label for="tahun" class="form-label fw-semibold text-dark">
                    Tahun <span class="badge text-bg-light border text-secondary fw-normal ms-1">Opsional</span>
                </label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-secondary">
                        <i class="bi bi-calendar" aria-hidden="true"></i>
                    </span>
                    <input type="number" id="tahun" name="tahun" min="2000" max="2100"
                           class="form-control @error('tahun') is-invalid @enderror"
                           value="{{ old('tahun', $dokumen->tahun ?? '') }}"
                           placeholder="Tahun">
                    @error('tahun')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label fw-semibold text-dark">
                Keterangan singkat <span class="badge text-bg-light border text-secondary fw-normal ms-1">Opsional</span>
            </label>
            <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="1000"
                      class="form-control @error('deskripsi') is-invalid @enderror"
                      placeholder="Keterangan singkat">{{ old('deskripsi', $dokumen->deskripsi ?? '') }}</textarea>
            @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="file" class="form-label fw-semibold text-dark">
                File PDF @if(empty($dokumen)) <span class="text-danger">*</span> @endif
            </label>

            <div class="p-3 border rounded-3 bg-light">
                @if(!empty($dokumen))
                    <div class="d-flex align-items-center justify-content-between gap-2 bg-white border rounded-3 p-2 px-3 mb-3 small">
                        <div class="d-flex align-items-center gap-2 min-w-0">
                            <i class="bi bi-file-earmark-pdf text-primary fs-5 flex-shrink-0" aria-hidden="true"></i>
                            <span class="text-truncate fw-medium text-dark">File saat ini</span>
                            <span class="text-secondary flex-shrink-0">({{ $dokumen->ukuran }})</span>
                        </div>
                        <a href="{{ asset('storage/' . $dokumen->file) }}" target="_blank" rel="noopener"
                           class="btn btn-outline-secondary btn-sm flex-shrink-0">
                            <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i>Buka
                        </a>
                    </div>
                @endif

                <input type="file" id="file" name="file" accept="application/pdf"
                       class="form-control bg-white @error('file') is-invalid @enderror"
                       {{ empty($dokumen) ? 'required' : '' }}>
                @error('file')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text mb-0">
                    Hanya PDF, maksimal 10 MB.
                    @if(!empty($dokumen))
                        Kosongkan jika tidak ingin mengganti.
                    @endif
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 border-top pt-3">
            <a href="{{ route('admin.dokumen-mutu.index') }}" class="btn btn-outline-secondary px-4">
                <i class="bi bi-x-lg me-1" aria-hidden="true"></i>Batal
            </a>
            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                <i class="bi bi-check-lg me-1" aria-hidden="true"></i>{{ $tombol ?? 'Simpan' }}
            </button>
        </div>
    </div>
</div>