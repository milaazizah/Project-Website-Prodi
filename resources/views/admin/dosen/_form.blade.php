@if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali isian Anda:</strong>
        <ul class="mb-0 small mt-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label for="nama" class="form-label fw-semibold text-navy">Nama Lengkap (beserta gelar)</label>
    <input type="text" id="nama" name="nama" required maxlength="255"
           class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $dosen->nama ?? '') }}"
           placeholder="Contoh: Dr. Nama Dosen, S.Kel., M.Si.">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="bidang_keahlian" class="form-label fw-semibold text-navy">Bidang Keahlian</label>
        <input type="text" id="bidang_keahlian" name="bidang_keahlian" required maxlength="255"
               class="form-control @error('bidang_keahlian') is-invalid @enderror"
               value="{{ old('bidang_keahlian', $dosen->bidang_keahlian ?? '') }}"
               placeholder="Contoh: Oseanografi Fisika">
        @error('bidang_keahlian') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="email" class="form-label fw-semibold text-navy">Email</label>
        <input type="email" id="email" name="email" required maxlength="255"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $dosen->email ?? '') }}"
               placeholder="nama@untad.ac.id">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-4">
    <label for="foto" class="form-label fw-semibold text-navy">
        Foto <span class="text-muted fw-normal">(opsional)</span>
    </label>

    <div class="d-flex flex-column flex-sm-row gap-3 align-items-start">
        <div class="preview-gambar preview-bulat">
            @if(!empty($dosen))
                <img src="{{ $dosen->foto_url }}" alt="Foto saat ini" id="previewImg">
            @else
                <img src="" alt="Pratinjau foto" id="previewImg" hidden>
                <span id="previewKosong"><i class="bi bi-person" aria-hidden="true"></i></span>
            @endif
        </div>
        <div class="flex-grow-1 w-100">
            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png"
                   class="form-control @error('foto') is-invalid @enderror">
            @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">
                Format JPG atau PNG, maksimal 2 MB. Foto persegi (rasio 1:1) hasilnya paling rapi.
                @if(!empty($dosen?->foto)) Biarkan kosong jika tidak ingin mengganti foto. @endif
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end gap-2 border-top pt-3">
    <a href="{{ route('admin.dosen.index') }}" class="btn btn-light border px-4">Batal</a>
    <button type="submit" class="btn btn-ocean px-4 fw-semibold">
        <i class="bi bi-check-lg me-1" aria-hidden="true"></i>{{ $tombol ?? 'Simpan' }}
    </button>
</div>

@push('scripts')
<script>
    // Pratinjau foto sebelum diunggah
    document.getElementById('foto').addEventListener('change', function () {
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