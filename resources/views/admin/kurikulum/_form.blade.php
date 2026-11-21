@if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali isian Anda:</strong>
        <ul class="mb-0 small mt-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-md-3">
        <label for="semester" class="form-label fw-semibold text-navy">Semester</label>
        <select id="semester" name="semester" required class="form-select @error('semester') is-invalid @enderror">
            <option value="">Pilih...</option>
            @for($i = 1; $i <= 8; $i++)
                <option value="{{ $i }}" @selected((int) old('semester', $kurikulum->semester ?? request('semester')) === $i)>Semester {{ $i }}</option>
            @endfor
        </select>
        @error('semester') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-sm-6 col-md-5">
        <label for="kode" class="form-label fw-semibold text-navy">Kode Mata Kuliah</label>
        <input type="text" id="kode" name="kode" required maxlength="20"
               class="form-control @error('kode') is-invalid @enderror"
               value="{{ old('kode', $kurikulum->kode ?? '') }}" placeholder="Contoh: KLT432201">
        @error('kode') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="sks" class="form-label fw-semibold text-navy">SKS</label>
        <input type="number" id="sks" name="sks" required min="1" max="10"
               class="form-control @error('sks') is-invalid @enderror"
               value="{{ old('sks', $kurikulum->sks ?? '') }}" placeholder="2">
        @error('sks') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-4">
    <label for="nama" class="form-label fw-semibold text-navy">Nama Mata Kuliah</label>
    <input type="text" id="nama" name="nama" required maxlength="255"
           class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $kurikulum->nama ?? '') }}" placeholder="Contoh: Oseanografi Umum">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="d-flex justify-content-end gap-2 border-top pt-3">
    <a href="{{ route('admin.kurikulum.index') }}" class="btn btn-light border px-4">Batal</a>
    <button type="submit" class="btn btn-ocean px-4 fw-semibold">
        <i class="bi bi-check-lg me-1" aria-hidden="true"></i>{{ $tombol ?? 'Simpan' }}
    </button>
</div>