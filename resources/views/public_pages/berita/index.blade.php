@extends('layouts.app')

@section('title', 'Berita & Kegiatan - Ilmu Kelautan Untad')

@section('content')

    <!-- ===== HEADER ===== -->
    <section class="hero hero-foto hero-foto-mini hero-gelombang position-relative section text-center overflow-hidden"
        style="--hero-img: url('{{ asset('asset/img/hero.jpg') }}')">
        <div class="container pb-4 position-relative">
            <h1 class="judul-hero fw-semibold anim-masuk">Berita &amp; Galeri Kegiatan</h1>
            <div class="accent-line mx-auto my-3 anim-masuk" style="--delay:.15s"></div>
            <p class="lead mb-0 mx-auto anim-masuk" style="max-width: 640px; --delay:.3s; opacity:.92;">
                Informasi terbaru seputar akademik, penelitian, dan aktivitas mahasiswa.
            </p>
        </div>
        <svg class="gelombang" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#F4F9FB" d="M0,40 C240,80 480,0 720,30 C960,60 1200,70 1440,30 L1440,80 L0,80 Z"></path>
        </svg>
    </section>

    <div class="container section">

        <!-- ===== FILTER & PENCARIAN ===== -->
        <div class="row g-3 align-items-center mb-4 reveal">
            <div class="col-lg">
                <div class="d-flex flex-wrap gap-2" role="group" aria-label="Filter kategori">
                    <a href="{{ route('berita.index', request()->only('q')) }}"
                        class="bk-pil {{ $kategoriAktif ? '' : 'aktif' }}">Semua</a>
                    @foreach ($daftarKategori as $kat)
                        <a href="{{ route('berita.index', array_merge(request()->only('q'), ['kategori' => $kat])) }}"
                            class="bk-pil {{ $kategoriAktif === $kat ? 'aktif' : '' }}">{{ $kat }}</a>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-4">
                <form method="GET" action="{{ route('berita.index') }}">
                    @if ($kategoriAktif)
                        <input type="hidden" name="kategori" value="{{ $kategoriAktif }}">
                    @endif
                    <div class="input-group">
                        <input type="search" name="q" value="{{ request('q') }}" class="form-control"
                            placeholder="Cari berita..." aria-label="Cari berita">
                        <button class="btn btn-primary" type="submit" aria-label="Cari"><i class="bi bi-search"
                                aria-hidden="true"></i></button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ===== GRID BERITA ===== -->
        <div class="row g-4 mb-5">
            @forelse($beritas as $berita)
                <div class="col-12 col-md-6 col-lg-4 reveal" style="--delay: {{ ($loop->index % 3) * 0.1 }}s;">
                    <article class="card h-100 border-0 shadow-sm card-hover kartu-aksen bk-kartu">
                        <a href="{{ route('berita.show', $berita->slug) }}" class="bk-thumb" tabindex="-1"
                            aria-hidden="true">
                            @if ($berita->gambar)
                                <img src="{{ asset('storage/' . $berita->gambar) }}" alt="" loading="lazy">
                            @else
                                <i class="bi bi-water"></i>
                            @endif
                        </a>

                        <div class="card-body d-flex flex-column">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span
                                    class="badge badge-kat badge-kat-{{ Str::slug($berita->kategori) }}">{{ $berita->kategori }}</span>
                                <small class="text-muted">{{ $berita->created_at->translatedFormat('d M Y') }}</small>
                            </div>
                            <h2 class="h5 card-title fw-bold text-navy">
                                <a href="{{ route('berita.show', $berita->slug) }}"
                                    class="text-reset text-decoration-none stretched-link">{{ $berita->juduls }}</a>
                            </h2>
                            <p class="card-text text-muted small flex-grow-1">
                                {{ Str::limit(strip_tags($berita->konten), 120) }}</p>
                            <span class="link-baca fw-semibold text-ocean mt-2">
                                Baca Selengkapnya <span class="panah">➔</span>
                            </span>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12 text-center py-5 reveal">
                    <span class="ikon-bulat ikon-besar mx-auto mb-3"><i class="bi bi-newspaper"
                            aria-hidden="true"></i></span>
                    <p class="text-muted mb-3">
                        {{ $kategoriAktif || request('q') ? 'Tidak ada berita yang cocok dengan pencarian Anda.' : 'Belum ada berita yang diterbitkan.' }}
                    </p>
                    @if ($kategoriAktif || request('q'))
                        <a href="{{ route('berita.index') }}" class="btn btn-outline-primary btn-sm">Tampilkan semua
                            berita</a>
                    @endif
                </div>
            @endforelse
        </div>

        @if ($beritas->hasPages())
            <div class="d-flex justify-content-center mb-5">{{ $beritas->links() }}</div>
        @endif

        <!-- ===== GALERI (otomatis dari gambar berita) ===== -->
        @if ($galeri->isNotEmpty())
            <div class="mb-4 reveal">
                <h2 class="section-title h3 text-navy fw-bold">Galeri Kegiatan</h2>
            </div>
            <div class="row g-3">
                @foreach ($galeri as $g)
                    <div class="col-6 col-md-4 reveal" style="--delay: {{ ($loop->index % 3) * 0.1 }}s;">
                        <a href="{{ route('berita.show', $g->slug) }}" class="bk-galeri d-block">
                            <img src="{{ asset('storage/' . $g->gambar) }}" alt="{{ $g->juduls }}" loading="lazy">
                            <span class="bk-galeri-caption">{{ Str::limit($g->juduls, 60) }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
