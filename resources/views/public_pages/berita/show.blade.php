@extends('layouts.app')

@section('title', $berita->juduls . ' - Ilmu Kelautan Untad')

@section('content')
    @php
        $menitBaca = max(1, (int) ceil(str_word_count(strip_tags($berita->konten)) / 200));
    @endphp

    <!-- ===== HEADER ===== -->
    <section class="hero hero-foto hero-foto-mini hero-gelombang position-relative section text-center overflow-hidden"
        style="--hero-img: url('{{ $berita->gambar ? asset('storage/' . $berita->gambar) : asset('asset/img/hero.jpg') }}')">
        <div class="container pb-4 position-relative">
            <span
                class="badge badge-kat badge-kat-{{ Str::slug($berita->kategori) }} mb-3 anim-masuk">{{ $berita->kategori }}</span>
            <h1 class="bk-judul-detail fw-semibold mx-auto anim-masuk" style="--delay:.1s">{{ $berita->juduls }}</h1>
            <p class="mb-0 mt-3 anim-masuk" style="--delay:.25s; opacity:.9;">
                <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>{{ $berita->created_at->translatedFormat('d F Y') }}
                <span class="mx-2" aria-hidden="true">&middot;</span>
                <i class="bi bi-clock me-1" aria-hidden="true"></i>{{ $menitBaca }} menit baca
            </p>
        </div>
        <svg class="gelombang" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#F4F9FB" d="M0,40 C240,80 480,0 720,30 C960,60 1200,70 1440,30 L1440,80 L0,80 Z"></path>
        </svg>
    </section>

    <div class="container section">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <nav aria-label="Navigasi" class="mb-4 reveal">
                    <a href="{{ route('berita.index') }}" class="text-decoration-none fw-semibold text-ocean bk-kembali">
                        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali ke daftar berita
                    </a>
                </nav>

                <article class="card border-0 shadow-sm kartu-aksen reveal">
                    @if ($berita->gambar)
                        <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->juduls }}"
                            class="bk-gambar-utama">
                    @endif

                    <div class="card-body p-4 p-md-5">
                        <div class="bk-isi">{!! nl2br(e($berita->konten)) !!}</div>

                        <hr class="my-4">

                        <!-- Bagikan -->
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="small fw-semibold text-muted me-1">Bagikan:</span>
                            <a href="https://wa.me/?text={{ urlencode($berita->juduls . ' ' . url()->current()) }}"
                                target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-whatsapp me-1" aria-hidden="true"></i>WhatsApp
                            </a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-facebook me-1" aria-hidden="true"></i>Facebook
                            </a>
                            <button type="button" id="salinTautan" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-link-45deg me-1" aria-hidden="true"></i><span>Salin tautan</span>
                            </button>
                        </div>
                    </div>
                </article>

                <!-- Sebelumnya / berikutnya -->
                @if ($sebelumnya || $berikutnya)
                    <div class="row g-3 mt-2 reveal">
                        <div class="col-sm-6">
                            @if ($sebelumnya)
                                <a href="{{ route('berita.show', $sebelumnya->slug) }}" class="bk-nav h-100">
                                    <small class="text-muted"><i class="bi bi-arrow-left me-1"
                                            aria-hidden="true"></i>Sebelumnya</small>
                                    <span class="fw-semibold text-navy">{{ Str::limit($sebelumnya->juduls, 70) }}</span>
                                </a>
                            @endif
                        </div>
                        <div class="col-sm-6">
                            @if ($berikutnya)
                                <a href="{{ route('berita.show', $berikutnya->slug) }}" class="bk-nav bk-nav-kanan h-100">
                                    <small class="text-muted">Berikutnya<i class="bi bi-arrow-right ms-1"
                                            aria-hidden="true"></i></small>
                                    <span class="fw-semibold text-navy">{{ Str::limit($berikutnya->juduls, 70) }}</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- ===== BERITA TERKAIT ===== -->
        @if ($terkait->isNotEmpty())
            <div class="mt-5">
                <div class="mb-4 reveal">
                    <h2 class="section-title h4 text-navy fw-bold">Berita {{ $berita->kategori }} Lainnya</h2>
                </div>
                <div class="row g-4">
                    @foreach ($terkait as $t)
                        <div class="col-12 col-md-6 col-lg-4 reveal" style="--delay: {{ $loop->index * 0.1 }}s;">
                            <article class="card h-100 border-0 shadow-sm card-hover kartu-aksen bk-kartu">
                                <a href="{{ route('berita.show', $t->slug) }}" class="bk-thumb" tabindex="-1"
                                    aria-hidden="true">
                                    @if ($t->gambar)
                                        <img src="{{ asset('storage/' . $t->gambar) }}" alt="" loading="lazy">
                                    @else
                                        <i class="bi bi-water"></i>
                                    @endif
                                </a>
                                <div class="card-body">
                                    <small class="text-muted">{{ $t->created_at->translatedFormat('d M Y') }}</small>
                                    <h3 class="h6 card-title fw-bold text-navy mt-1 mb-0">
                                        <a href="{{ route('berita.show', $t->slug) }}"
                                            class="text-reset text-decoration-none stretched-link">{{ $t->juduls }}</a>
                                    </h3>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        // Salin tautan artikel
        document.getElementById('salinTautan').addEventListener('click', function() {
            const label = this.querySelector('span');
            navigator.clipboard.writeText(window.location.href).then(function() {
                label.textContent = 'Tersalin!';
                setTimeout(function() {
                    label.textContent = 'Salin tautan';
                }, 2000);
            });
        });
    </script>
@endpush
