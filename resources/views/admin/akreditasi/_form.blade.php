@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 small">
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label for="judul" class="form-label fw-semibold">Judul SK</label>
    <input type="text" id="judul" name="judul" required maxlength="255"
        class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $akreditasi->judul ?? '') }}"
        placeholder="Masukkan Judul">
    @error('judul')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="lembaga" class="form-label fw-semibold">Lembaga</label>
        <input type="text" id="lembaga" name="lembaga" required maxlength="100"
            class="form-control @error('lembaga') is-invalid @enderror"
            value="{{ old('lembaga', $akreditasi->lembaga ?? 'BAN-PT') }}">
        @error('lembaga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="peringkat" class="form-label fw-semibold">Peringkat <span
                class="text-muted fw-normal"></span></label>
        <input type="text" id="peringkat" name="peringkat" maxlength="50"
            class="form-control @error('peringkat') is-invalid @enderror"
            value="{{ old('peringkat', $akreditasi->peringkat ?? '') }}" placeholder="Masukkan Peringkat">
        @error('peringkat')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="nomor_sk" class="form-label fw-semibold">Nomor SK <span class="text-muted fw-normal"></span></label>
    <input type="text" id="nomor_sk" name="nomor_sk" maxlength="255"
        class="form-control @error('nomor_sk') is-invalid @enderror"
        value="{{ old('nomor_sk', $akreditasi->nomor_sk ?? '') }}">
    @error('nomor_sk')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="tanggal" class="form-label fw-semibold">Tanggal terbit</label>
        <input type="date" id="tanggal" name="tanggal" required max="{{ now()->toDateString() }}"
            class="form-control @error('tanggal') is-invalid @enderror"
            value="{{ old('tanggal', isset($akreditasi) && $akreditasi->tanggal ? $akreditasi->tanggal->format('Y-m-d') : '') }}">
        @error('tanggal')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="masa_berlaku" class="form-label fw-semibold">Masa berlaku <span
                class="text-muted fw-normal">(opsional)</span></label>
        <input type="text" id="masa_berlaku" name="masa_berlaku" maxlength="100"
            class="form-control @error('masa_berlaku') is-invalid @enderror"
            value="{{ old('masa_berlaku', $akreditasi->masa_berlaku ?? '') }}">
        @error('masa_berlaku')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="file" class="form-label fw-semibold">File PDF SK</label>
    @if (!empty($akreditasi))
        <div class="small mb-2">
            <i class="bi bi-file-earmark-pdf text-danger me-1" aria-hidden="true"></i>
            <a href="{{ asset('storage/' . $akreditasi->file) }}" target="_blank" rel="noopener">File saat ini</a>
        </div>
    @endif
    <input type="file" id="file" name="file" accept="application/pdf"
        class="form-control @error('file') is-invalid @enderror" {{ empty($akreditasi) ? 'required' : '' }}>
    @error('file')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">Hanya PDF, maksimal 10 MB. @if (!empty($akreditasi))
            Kosongkan jika tidak ingin mengganti.
        @endif
    </div>
</div>


<div class="d-flex justify-content-end gap-2 border-top pt-3">
    <a href="{{ route('admin.akreditasi.index') }}" class="btn btn-light border px-4">Batal</a>
    <button type="submit" class="btn btn-primary px-4 fw-semibold">{{ $tombol ?? 'Simpan' }}</button>
</div>
