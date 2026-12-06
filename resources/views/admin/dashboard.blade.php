@extends('layouts.admin')

@section('title', 'Dashboard')
@section('judul_halaman', 'Dashboard')
@section('subjudul', 'Ringkasan konten website program studi')

@section('content')
    @php
        $waktuWita = now('Asia/Makassar');
        $jam = (int) $waktuWita->format('H');
        $salam =
            $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));

        // [label, nilai, ikon, warna Bootstrap, rute daftar, rute tambah, teks tombol]
        // nilai null = modul belum ada, otomatis disembunyikan
        $modul = collect([
            ['Berita', $total, 'bi-newspaper', 'primary', 'admin.berita.index', 'admin.berita.create', 'Berita'],
            ['Dosen', $totalDosen, 'bi-people', 'warning', 'admin.dosen.index', 'admin.dosen.create', 'Dosen'],
            [
                'Mata Kuliah',
                $totalMatkul,
                'bi-journal-bookmark',
                'danger',
                'admin.kurikulum.index',
                'admin.kurikulum.create',
                'Mata Kuliah',
            ],
            ['Total SKS', $totalSks, 'bi-calculator', 'info', 'admin.kurikulum.index', null, null],
            [
                'Fasilitas',
                $totalFasilitas,
                'bi-building',
                'success',
                'admin.fasilitas.index',
                'admin.fasilitas.create',
                'Fasilitas',
            ],
            [
                'Akreditasi',
                $totalAkreditasi,
                'bi-patch-check',
                'primary',
                'admin.akreditasi.index',
                'admin.akreditasi.create',
                'Sertifikat',
            ],
            ['Anggota GKM', $totalGkm, 'bi-award', 'danger', 'admin.gkm.index', 'admin.gkm.create', 'Anggota GKM'],
            [
                'Dokumen Mutu',
                $totalDokumen,
                'bi-file-earmark-check',
                'secondary',
                'admin.dokumen-mutu.index',
                'admin.dokumen-mutu.create',
                'Dokumen',
            ],
        ])->filter(fn($m) => !is_null($m[1]) && Route::has($m[4]));

        $kategori = ['Penelitian' => 'info', 'Akademik' => 'danger', 'Kemahasiswaan' => 'warning'];
        $maks = max(1, (int) ($perKat->max() ?? 1));
    @endphp

    {{-- Sapaan --}}
    <div class="card border-0 bg-primary text-white shadow-sm mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3 p-4">
            <div>
                <h2 class="h4 fw-semibold mb-1">{{ $salam }}, Admin!</h2>
                <p class="mb-0 small opacity-75">{{ $waktuWita->translatedFormat('l, d F Y') }}</p>
            </div>
            <a href="/" target="_blank" rel="noopener" class="btn btn-light btn-sm fw-semibold">
                <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i>Lihat Situs
            </a>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3 mb-4">
        @foreach ($modul as [$label, $nilai, $ikon, $warna, $rute])
            <div class="col">
                <a href="{{ route($rute) }}" class="card h-100 border-0 shadow-sm text-decoration-none hover-lift">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span
                            class="d-flex align-items-center justify-content-center rounded-circle bg-{{ $warna }} bg-opacity-10 text-{{ $warna }} fs-4 flex-shrink-0"
                            style="width:52px;height:52px">
                            <i class="bi {{ $ikon }}" aria-hidden="true"></i>
                        </span>
                        <div>
                            <div class="fs-3 fw-bold lh-1 text-dark">{{ $nilai }}</div>
                            <div class="small text-secondary">{{ $label }}</div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    {{-- Aksi cepat --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex flex-wrap align-items-center gap-2">
            <span class="fw-semibold text-secondary me-2"><i class="bi bi-lightning-charge-fill text-warning me-1"
                    aria-hidden="true"></i>Tambah cepat:</span>
            @foreach ($modul->filter(fn($m) => $m[5] && Route::has($m[5])) as $m)
                <a href="{{ route($m[5]) }}" class="btn btn-outline-primary btn-sm hover-lift">
                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>{{ $m[6] }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="row g-4">
        {{-- Berita per kategori --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold py-3">Berita per Kategori</div>
                <div class="card-body">
                    @foreach ($kategori as $nama => $warna)
                        @php
                            $jumlah = (int) ($perKat[$nama] ?? 0);
                            $persen = round(($jumlah / $maks) * 100);
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-semibold">{{ $nama }}</span>
                                <span class="text-secondary">{{ $jumlah }} berita</span>
                            </div>
                            <div class="progress" role="progressbar" aria-label="{{ $nama }}"
                                aria-valuenow="{{ $persen }}" aria-valuemin="0" aria-valuemax="100"
                                style="height:10px">
                                <div class="progress-bar bg-{{ $warna }}" style="width: {{ $persen }}%">
                                </div>
                            </div>
                        </div>
                    @endforeach
                    @if ($total === 0)
                        <p class="text-secondary small text-center mb-0">Belum ada berita.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Dosen terbaru --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <span class="fw-semibold">Dosen Terbaru</span>
                    <a href="{{ route('admin.dosen.index') }}" class="small text-decoration-none">Lihat semua</a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($dosenTerbaru as $d)
                        <a href="{{ route('admin.dosen.edit', $d) }}"
                            class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 hover-shift">
                            <img src="{{ $d->foto_url }}" alt="" width="44" height="44"
                                class="rounded-circle object-fit-cover flex-shrink-0" loading="lazy">
                            <div class="text-truncate">
                                <div class="fw-semibold text-truncate">{{ $d->nama }}</div>
                                <div class="small text-secondary text-truncate">{{ $d->bidang_keahlian }}</div>
                            </div>
                        </a>
                    @empty
                        <div class="list-group-item text-center text-secondary py-5">Belum ada data dosen.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Berita terbaru --}}
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <span class="fw-semibold">Berita Terbaru</span>
                    <a href="{{ route('admin.berita.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah
                    </a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($terbaru as $b)
                        <a href="{{ route('admin.berita.edit', $b) }}"
                            class="list-group-item list-group-item-action d-flex justify-content-between align-items-center gap-3 py-3 hover-shift">
                            <div class="text-truncate">
                                <div class="fw-semibold text-truncate">{{ $b->juduls }}</div>
                                <div class="small text-secondary">{{ $b->created_at->translatedFormat('d M Y') }}</div>
                            </div>
                            <span
                                class="badge text-bg-{{ $kategori[$b->kategori] ?? 'secondary' }}">{{ $b->kategori }}</span>
                        </a>
                    @empty
                        <div class="list-group-item text-center text-secondary py-5">Belum ada berita.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.hover-lift').forEach(function(el) {
                el.style.transition = 'transform 0.2s ease, box-shadow 0.2s ease';
                el.addEventListener('mouseenter', function() {
                    el.style.transform = 'translateY(-3px)';
                    el.classList.remove('shadow-sm');
                    el.classList.add('shadow');
                });
                el.addEventListener('mouseleave', function() {
                    el.style.transform = '';
                    el.classList.remove('shadow');
                    el.classList.add('shadow-sm');
                });
            });

            document.querySelectorAll('.hover-shift').forEach(function(el) {
                el.style.transition = 'transform 0.2s ease';
                el.addEventListener('mouseenter', function() {
                    el.style.transform = 'translateX(4px)';
                });
                el.addEventListener('mouseleave', function() {
                    el.style.transform = '';
                });
            });
        });
    </script>
@endpush
