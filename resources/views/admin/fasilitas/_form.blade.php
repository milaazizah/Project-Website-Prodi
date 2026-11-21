@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 small">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<div class="row g-3 mb-3">
    <div class="col-md-8">
        <label for="nama" class="form-label fw-semibold text-navy">Nama Fasilitas</label>
        <input type="text" id="nama" name="nama" required maxlength="255"
               class="form-control @error('nama') is-invalid @enderror"
               value="{{ old('nama', $fasilitas->nama ?? '') }}" placeholder="Contoh: Laboratorium Oseanografi">
        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label for="kategori" class="form-label fw-semibold text-navy">Kategori</label>
        <select id="kategori" name="kategori" required class="form-select @error('kategori') is-invalid @enderror">
            <option value="">Pilih...</option>
            @foreach(\App\Http\Controllers\Admin\FasilitasAdminController::KATEGORI as $k)
                <option value="{{ $k }}" @selected(old('kategori', $fasilitas->kategori ?? '') === $k)>{{ $k }}</option>
            @endforeach
        </select>
        @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label fw-semibold text-navy">Deskripsi <span class="text-muted fw-normal">(opsional)</span></label>
    <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="2000"
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $fasilitas->deskripsi ?? '') }}</textarea>
    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-4">
    <label for="gambar" class="form-label fw-semibold text-navy">Foto <span class="text-muted fw-normal">(opsional)</span></label>
    @if(!empty($fasilitas->gambar))
        <div class="mb-2"><img src="{{ asset('storage/' . $fasilitas->gambar) }}" alt="Foto saat ini" class="rounded border" style="max-height:160px"></div>
    @endif
    <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp"
           class="form-control @error('gambar') is-invalid @enderror">
    @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    <div class="form-text">JPG, PNG, atau WebP, maksimal 3 MB. @if(!empty($fasilitas)) Kosongkan jika tidak ingin mengganti. @endif</div>
</div>

<div class="d-flex justify-content-end gap-2 border-top pt-3">
    <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-light border px-4">Batal</a>
    <button type="submit" class="btn btn-ocean px-4 fw-semibold">{{ $tombol ?? 'Simpan' }}</button>
</div>