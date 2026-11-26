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
    <div class="card-body p-4">
        <div class="row g-3 mb-3">
            <div class="col-md-8">
                <label for="nama" class="form-label fw-semibold text-dark">
                    Nama Fasilitas <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-secondary">
                        <i class="bi bi-building" aria-hidden="true"></i>
                    </span>
                    <input type="text" id="nama" name="nama" required maxlength="255"
                           class="form-control @error('nama') is-invalid @enderror"
                           value="{{ old('nama', $fasilitas->nama ?? '') }}"
                           placeholder="Nama fasilitas">
                    @error('nama')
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
                        <option value="">Pilih kategori</option>
                        @foreach(\App\Http\Controllers\Admin\FasilitasAdminController::KATEGORI as $k)
                            <option value="{{ $k }}" @selected(old('kategori', $fasilitas->kategori ?? '') === $k)>
                                {{ $k }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label fw-semibold text-dark">
                Deskripsi <span class="badge text-bg-light border text-secondary fw-normal ms-1">Opsional</span>
            </label>
            <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="2000"
                      class="form-control @error('deskripsi') is-invalid @enderror"
                      placeholder="Deskripsi fasilitas">{{ old('deskripsi', $fasilitas->deskripsi ?? '') }}</textarea>
            @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="gambar" class="form-label fw-semibold text-dark">
                Foto <span class="badge text-bg-light border text-secondary fw-normal ms-1">Opsional</span>
            </label>

            <div class="p-3 border rounded-3 bg-light">
                @if(!empty($fasilitas->gambar))
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $fasilitas->gambar) }}" alt="Foto saat ini"
                             class="rounded-3 border bg-white object-fit-cover" style="max-height: 160px;">
                    </div>
                @endif

                <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp"
                       class="form-control bg-white @error('gambar') is-invalid @enderror">
                @error('gambar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text mb-0">
                    JPG, PNG, atau WebP, maksimal 3 MB.
                    @if(!empty($fasilitas))
                        Kosongkan jika tidak ingin mengganti.
                    @endif
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 border-top pt-3 mt-4">
            <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-outline-secondary px-4">
                <i class="bi bi-x-lg me-1" aria-hidden="true"></i>Batal
            </a>
            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                <i class="bi bi-check-lg me-1" aria-hidden="true"></i>{{ $tombol ?? 'Simpan' }}
            </button>
        </div>
    </div>
</div>