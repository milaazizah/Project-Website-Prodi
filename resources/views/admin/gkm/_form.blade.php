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

@if($dosens->isEmpty())
    <div class="alert alert-warning d-flex align-items-center justify-content-between gap-2 small mb-4" role="alert">
        <div>
            <i class="bi bi-info-circle-fill me-1" aria-hidden="true"></i>
            Semua dosen sudah menjadi anggota GKM, atau data dosen masih kosong.
        </div>
        <a href="{{ route('admin.dosen.create') }}" class="alert-link text-nowrap">Tambah dosen baru</a>
    </div>
@endif

<div class="card border shadow-sm bg-white w-100">
    <div class="card-body p-4">
        <div class="mb-3">
            <label for="dosen_id" class="form-label fw-semibold text-dark">
                Dosen <span class="text-danger">*</span>
            </label>
            <div class="input-group">
                <span class="input-group-text bg-light text-secondary">
                    <i class="bi bi-person-check" aria-hidden="true"></i>
                </span>
                <select id="dosen_id" name="dosen_id" required
                        class="form-select @error('dosen_id') is-invalid @enderror">
                    <option value="">Pilih dosen</option>
                    @foreach($dosens as $d)
                        <option value="{{ $d->id }}" @selected((int) old('dosen_id', $anggota->dosen_id ?? 0) === $d->id)>
                            {{ $d->nama }} @if($d->bidang_keahlian) &mdash; {{ $d->bidang_keahlian }} @endif
                        </option>
                    @endforeach
                </select>
                @error('dosen_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
        </div>

        <div class="mb-4">
            <label for="jabatan" class="form-label fw-semibold text-dark">
                Jabatan di GKM <span class="text-danger">*</span>
            </label>
            <div class="input-group">
                <span class="input-group-text bg-light text-secondary">
                    <i class="bi bi-award" aria-hidden="true"></i>
                </span>
                <select id="jabatan" name="jabatan" required
                        class="form-select @error('jabatan') is-invalid @enderror">
                    @foreach(\App\Http\Controllers\Admin\GkmAdminController::JABATAN as $j)
                        <option value="{{ $j }}" @selected(old('jabatan', $anggota->jabatan ?? 'Anggota') === $j)>
                            {{ $j }}
                        </option>
                    @endforeach
                </select>
                @error('jabatan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 border-top pt-3 mt-4">
            <a href="{{ route('admin.gkm.index') }}" class="btn btn-outline-secondary px-4">
                <i class="bi bi-x-lg me-1" aria-hidden="true"></i>Batal
            </a>
            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                <i class="bi bi-check-lg me-1" aria-hidden="true"></i>{{ $tombol ?? 'Simpan' }}
            </button>
        </div>
    </div>
</div>