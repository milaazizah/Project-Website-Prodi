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
    <label for="dosen_id" class="form-label fw-semibold">Dosen</label>
    <select id="dosen_id" name="dosen_id" class="form-select @error('dosen_id') is-invalid @enderror">
        <option value="">Pilih dosen</option>
        @foreach ($dosens as $d)
            <option value="{{ $d->id }}" @selected((int) old('dosen_id', $anggota->dosen_id ?? 0) === $d->id)>
                {{ $d->nama }}
            </option>
        @endforeach
    </select>
    @error('dosen_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">Untuk dosen, nama dan foto diambil otomatis dari data dosen.</div>
</div>

<div id="blokManual" class="border rounded p-3 mb-3 bg-light">
    <div class="small fw-semibold text-secondary mb-2">Data tenaga kependidikan</div>
    <div class="row g-3">
        <div class="col-md-6">
            <label for="nama" class="form-label">Nama lengkap</label>
            <input type="text" id="nama" name="nama" maxlength="255"
                class="form-control @error('nama') is-invalid @enderror"
                value="{{ old('nama', $anggota->nama ?? '') }}">
            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="keterangan" class="form-label">Keterangan</label>
            <input type="text" id="keterangan" name="keterangan" maxlength="255" class="form-control"
                placeholder="Tenaga Kependidikan" value="{{ old('keterangan', $anggota->keterangan ?? '') }}">
        </div>
        <div class="col-12">
            <label for="foto" class="form-label">Foto <span class="text-muted"></span></label>
            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png"
                class="form-control @error('foto') is-invalid @enderror">
            @error('foto')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="mb-4">
    <label for="jabatan" class="form-label fw-semibold">Jabatan di GKM</label>
    <select id="jabatan" name="jabatan" required class="form-select @error('jabatan') is-invalid @enderror">
        @foreach (\App\Http\Controllers\Admin\GkmAdminController::JABATAN as $j)
            <option value="{{ $j }}" @selected(old('jabatan', $anggota->jabatan ?? 'Anggota') === $j)>{{ $j }}</option>
        @endforeach
    </select>
    @error('jabatan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex justify-content-end gap-2 border-top pt-3">
    <a href="{{ route('admin.gkm.index') }}" class="btn btn-light border px-4">Batal</a>
    <button type="submit" class="btn btn-primary px-4 fw-semibold">{{ $tombol ?? 'Simpan' }}</button>
</div>

@push('scripts')
    <script>
        (function() {
            const pilih = document.getElementById('dosen_id');
            const blok = document.getElementById('blokManual');

            function atur() {
                blok.classList.toggle('d-none', pilih.value !== '');
            }
            pilih.addEventListener('change', atur);
            atur();
        })();
    </script>
@endpush
