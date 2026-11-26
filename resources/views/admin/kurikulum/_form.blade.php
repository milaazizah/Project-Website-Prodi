@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <div class="d-flex align-items-start gap-2">
            <i class="bi bi-exclamation-triangle-fill fs-5 mt-1 flex-shrink-0" aria-hidden="true"></i>
            <div>
                <div class="fw-semibold">Periksa kembali isian Anda:</div>
                <ul class="mb-0 small mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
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
            <div class="col-sm-6 col-md-3">
                <label for="semester" class="form-label fw-semibold text-dark">
                    Semester <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-secondary">
                        <i class="bi bi-calendar2-week" aria-hidden="true"></i>
                    </span>
                    <select id="semester" name="semester" required
                            class="form-select @error('semester') is-invalid @enderror">
                        <option value="">Pilih semester</option>
                        @for($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}" @selected((int) old('semester', $kurikulum->semester ?? request('semester')) === $i)>
                                Semester {{ $i }}
                            </option>
                        @endfor
                    </select>
                    @error('semester')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-sm-6 col-md-5">
                <label for="kode" class="form-label fw-semibold text-dark">
                    Kode Mata Kuliah <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-secondary">
                        <i class="bi bi-upc-scan" aria-hidden="true"></i>
                    </span>
                    <input type="text" id="kode" name="kode" required maxlength="20"
                           class="form-control @error('kode') is-invalid @enderror"
                           value="{{ old('kode', $kurikulum->kode ?? '') }}"
                           placeholder="Kode mata kuliah">
                    @error('kode')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-md-4">
                <label for="sks" class="form-label fw-semibold text-dark">
                    SKS <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-secondary">
                        <i class="bi bi-calculator" aria-hidden="true"></i>
                    </span>
                    <input type="number" id="sks" name="sks" required min="1" max="10"
                           class="form-control @error('sks') is-invalid @enderror"
                           value="{{ old('sks', $kurikulum->sks ?? '') }}"
                           placeholder="SKS">
                    <span class="input-group-text bg-light text-secondary small">SKS</span>
                    @error('sks')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="mb-4">
            <label for="nama" class="form-label fw-semibold text-dark">
                Nama Mata Kuliah <span class="text-danger">*</span>
            </label>
            <div class="input-group">
                <span class="input-group-text bg-light text-secondary">
                    <i class="bi bi-journal-bookmark" aria-hidden="true"></i>
                </span>
                <input type="text" id="nama" name="nama" required maxlength="255"
                       class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama', $kurikulum->nama ?? '') }}"
                       placeholder="Nama mata kuliah">
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 border-top pt-3 mt-4">
            <a href="{{ route('admin.kurikulum.index') }}" class="btn btn-outline-secondary px-4">
                <i class="bi bi-x-lg me-1" aria-hidden="true"></i>Batal
            </a>
            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                <i class="bi bi-check-lg me-1" aria-hidden="true"></i>{{ $tombol ?? 'Simpan' }}
            </button>
        </div>
    </div>
</div>