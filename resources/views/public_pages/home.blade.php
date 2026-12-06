@extends('layouts.app')

@section('title', 'Beranda - Ilmu Kelautan Universitas Tadulako')

@section('content')

    @php
        // Gelembung hero: [posisi kiri, ukuran, durasi, jeda mulai]
        $gelembung = [
            ['6%', '18px', '11s', '0s'],
            ['15%', '34px', '15s', '3s'],
            ['28%', '14px', '10s', '6s'],
            ['41%', '26px', '13s', '1.5s'],
            ['57%', '16px', '12s', '7s'],
            ['70%', '38px', '16s', '2s'],
            ['82%', '20px', '11s', '5s'],
            ['93%', '28px', '14s', '8s'],
        ];

        $fotoSejarah = file_exists(public_path('asset/img/Sejarah.jpeg'))
            ? 'asset/img/Sejarah.jpeg'
            : 'asset/img/hero.jpg';

        $fokus = [
            ['bi-mortarboard-fill', 'Pendidikan', 'Pendidikan tinggi kelautan yang berkualitas dan profesional.'],
            ['bi-search', 'Riset', 'Riset kolaboratif di bidang kelautan dan pesisir yang solutif.'],
            ['bi-people-fill', 'Pengabdian', 'Pengabdian kepada masyarakat berbasis potensi bahari lokal.'],
        ];

    @endphp

    <!-- ===== HERO ===== -->
    <section class="hero-foto hero-gelombang section position-relative overflow-hidden"
        style="--hero-img: url('{{ asset('asset/img/hero.jpg') }}')">

        @foreach ($gelembung as [$x, $s, $d, $w])
            <span class="gelembung" aria-hidden="true"
                style="--x: {{ $x }}; --s: {{ $s }}; --d: {{ $d }}; --w: {{ $w }};"></span>
        @endforeach

        <div class="container px-4 position-relative">
            <div class="row justify-content-center text-center">
                <div class="col-lg-10">
                    <h1 class="judul-hero fw-semibold mb-3 anim-masuk">Menjelajahi Potensi Bahari, Membangun Masa Depan
                        Unggul</h1>
                    <div class="accent-line mx-auto mb-4 anim-masuk" style="--delay:.2s"></div>
                    <p class="lead mb-0 text-white opacity-90 mx-auto anim-masuk" style="max-width:700px; --delay:.35s;">
                        Program Studi Ilmu Kelautan Universitas Tadulako
                    </p>
                </div>
            </div>
        </div>

        <a href="#selamat" class="scroll-cue d-none d-md-grid" aria-label="Gulir ke bawah">
            <i class="bi bi-chevron-double-down" aria-hidden="true"></i>
        </a>

        <svg class="gelombang" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0,40 C240,80 480,0 720,40 C960,80 1200,0 1440,40 L1440,80 L0,80 Z" fill="#F4F9FB" />
        </svg>
    </section>

    <!-- ===== SAMBUTAN + ANGKA RINGKAS ===== -->
    <section id="selamat" class="section bg-light position-relative overflow-hidden">
        <i class="bi bi-water dekor-mengambang" aria-hidden="true"></i>

        <div class="container text-center position-relative">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="h3 text-primary fw-semibold mb-3 reveal">Selamat Datang di di Program Studi Ilmu Kelautan
                    </h2>
                    <div class="accent-line garis-tumbuh mx-auto mb-4 reveal" style="--delay:.1s"></div>
                    <p class="text-body-secondary lead mb-0 reveal" style="--delay:.2s">
                        Hadir sebagai wadah pengembangan pendidikan dan riset kelautan yang berlandaskan potensi sumber daya
                        pesisir dan laut Sulawesi Tengah, serta berkomitmen mencetak lulusan yang kompeten dalam eksplorasi,
                        konservasi, dan pengelolaan sumber daya laut secara berkelanjutan.
                    </p>
                </div>
            </div>


        </div>
    </section>

    <!-- ===== SEJARAH PROGRAM STUDI ===== -->
    <section class="section bg-white">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6 reveal reveal-kiri">
                    <div class="sejarah-foto">
                        <img src="{{ asset($fotoSejarah) }}" alt="Kegiatan Program Studi Ilmu Kelautan Universitas Tadulako"
                            loading="lazy">
                    </div>
                </div>

                <div class="col-lg-6 reveal reveal-kanan" style="--delay:.15s">
                    <span class="label-bagian"><i class="bi bi-clock-history me-1" aria-hidden="true"></i>Sejarah Program
                        Studi</span>
                    <h2 class="section-title h3 fw-semibold text-navy mt-2 mb-4">Program Studi Baru dengan Fokus Penguatan
                        Mutu</h2>


                    <p class="text-secondary teks-rata mb-4" style="line-height:1.85;">
                        Program Studi Ilmu Kelautan Universitas Tadulako resmi berdiri pada 8 Juli 2024 di bawah naungan
                        Fakultas Peternakan dan Perikanan. Kehadirannya dilatarbelakangi oleh besarnya potensi sumber daya
                        pesisir dan laut Sulawesi Tengah serta kebutuhan tenaga ahli di bidang kelautan untuk mendukung
                        pengelolaan sumber daya laut secara berkelanjutan. Dengan fokus pada eksplorasi, konservasi, dan
                        mitigasi lingkungan laut, program studi ini berkomitmen mengembangkan pendidikan, penelitian, dan
                        pengabdian kepada masyarakat.
                    </p>
                    <a href="/profil" class="btn btn-outline-primary px-4 btn-panah">
                        Selengkapnya tentang Prodi <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            <div class="row g-4 mt-4 mt-lg-5">
                @foreach ($fokus as [$ikon, $judul, $teks])
                    <div class="col-md-4 reveal" style="--delay: {{ $loop->index * 0.15 }}s;">
                        <div class="fokus-kartu h-100 p-4 card-hover">
                            <span class="ikon-bulat mb-3"><i class="bi {{ $ikon }}" aria-hidden="true"></i></span>
                            <h3 class="h5 fw-semibold text-navy mb-2">{{ $judul }}</h3>
                            <p class="text-secondary small mb-0">{{ $teks }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ===== FASILITAS UNGGULAN ===== -->
    @if ($fasilitas->isNotEmpty())
        <section class="section bg-light">
            <div class="container">
                <div class="d-flex justify-content-between align-items-end mb-4 reveal">
                    <h2 class="section-title h3 fw-semibold text-navy mb-0">Fasilitas Program Studi</h2>
                    <a href="/fasilitas" class="fw-semibold text-decoration-none text-ocean d-none d-sm-inline">Lihat semua
                        <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
                <div class="row g-4">
                    @foreach ($fasilitas as $f)
                        <div class="col-12 col-md-6 col-lg-4 reveal" style="--delay: {{ $loop->index * 0.1 }}s;">
                            <article class="card h-100 border-0 shadow-sm card-hover kartu-aksen bk-kartu">
                                <a href="/fasilitas" class="bk-thumb" tabindex="-1" aria-hidden="true">
                                    @if ($f->gambar)
                                        <img src="{{ asset('storage/' . $f->gambar) }}" alt="" loading="lazy">
                                    @else
                                        <i class="bi bi-building"></i>
                                    @endif
                                </a>
                                <div class="card-body">
                                    <h3 class="h5 card-title fw-bold text-navy">{{ $f->nama }}</h3>
                                    @if ($f->deskripsi)
                                        <p class="card-text text-muted small mb-0">{{ Str::limit($f->deskripsi, 100) }}</p>
                                    @endif
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- ===== BERITA TERBARU ===== -->
    @if ($beritas->isNotEmpty())
        <section class="section bg-white">
            <div class="container">
                <div class="d-flex justify-content-between align-items-end mb-4 reveal">
                    <h2 class="section-title h3 fw-semibold text-navy mb-0">Berita Terbaru</h2>
                    <a href="/berita" class="fw-semibold text-decoration-none text-ocean d-none d-sm-inline">Semua berita <i
                            class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
                <div class="row g-4">
                    @foreach ($beritas as $b)
                        <div class="col-12 col-md-6 col-lg-4 reveal" style="--delay: {{ $loop->index * 0.1 }}s;">
                            <article class="card h-100 border-0 shadow-sm card-hover kartu-aksen bk-kartu">
                                <div class="bk-thumb">
                                    @if ($b->gambar)
                                        <img src="{{ asset('storage/' . $b->gambar) }}" alt="" loading="lazy">
                                    @else
                                        <i class="bi bi-water"></i>
                                    @endif
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span
                                            class="badge badge-kat badge-kat-{{ Str::slug($b->kategori) }}">{{ $b->kategori }}</span>
                                        <small class="text-muted">{{ $b->created_at->translatedFormat('d M Y') }}</small>
                                    </div>
                                    <h3 class="h5 card-title fw-bold text-navy">
                                        <a href="{{ route('berita.show', $b->slug) }}"
                                            class="text-reset text-decoration-none stretched-link">{{ $b->juduls }}</a>
                                    </h3>
                                    <p class="card-text text-muted small mb-0">
                                        {{ Str::limit(strip_tags($b->konten), 100) }}</p>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif


@endsection

@push('scripts')
    <script>
        // Angka ringkas menghitung naik saat terlihat
        (function() {
            if (matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) return;
            const io = new IntersectionObserver(function(entries) {
                entries.forEach(function(e) {
                    if (!e.isIntersecting) return;
                    io.unobserve(e.target);
                    const el = e.target,
                        target = parseInt(el.dataset.hitung, 10) || 0,
                        mulai = performance.now();
                    (function langkah(now) {
                        const t = Math.min((now - mulai) / 900, 1);
                        el.textContent = Math.round(target * (1 - Math.pow(1 - t, 3)));
                        if (t < 1) requestAnimationFrame(langkah);
                    })(mulai);
                });
            }, {
                threshold: 0.5
            });
            document.querySelectorAll('[data-hitung]').forEach(function(el) {
                io.observe(el);
            });
        })();
    </script>
@endpush
