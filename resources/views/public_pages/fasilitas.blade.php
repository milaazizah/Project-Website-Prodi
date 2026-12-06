@extends('layouts.app')

@section('title', 'Fasilitas - Ilmu Kelautan Universitas Tadulako')

@section('content')

    <section class="hero hero-foto hero-foto-mini hero-gelombang position-relative section text-center overflow-hidden"
        style="--hero-img: url('{{ asset('asset/img/hero.jpg') }}')">
        <div class="container pb-4 position-relative">
            <h1 class="judul-hero fw-semibold anim-masuk">Fasilitas Program Studi</h1>
            <div class="accent-line mx-auto my-3 anim-masuk" style="--delay:.15s"></div>
            <p class="lead mb-0 mx-auto anim-masuk" style="max-width: 640px; --delay:.3s; opacity:.92;">
                Laboratorium, peralatan, dan sarana penunjang pembelajaran dan penelitian kelautan.
            </p>
        </div>
        <svg class="gelombang" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#F4F9FB" d="M0,40 C240,80 480,0 720,30 C960,60 1200,70 1440,30 L1440,80 L0,80 Z"></path>
        </svg>
    </section>

    <div class="container section">
        @forelse($daftar as $kategori => $items)
            <div class="mb-4 reveal">
                <h2 class="section-title h4 text-navy fw-bold">{{ $kategori }}</h2>
            </div>
            <div class="row g-4 mb-5">
                @foreach ($items as $f)
                    <div class="col-12 col-md-6 col-lg-4 reveal" style="--delay: {{ ($loop->index % 3) * 0.1 }}s;">
                        <article class="card h-100 border-0 shadow-sm card-hover kartu-aksen bk-kartu">
                            <div class="bk-thumb">
                                @if ($f->gambar)
                                    <img src="{{ asset('storage/' . $f->gambar) }}" alt="{{ $f->nama }}"
                                        loading="lazy">
                                @else
                                    <i class="bi bi-building"></i>
                                @endif
                            </div>
                            <div class="card-body">
                                <h3 class="h5 card-title fw-bold text-navy">{{ $f->nama }}</h3>
                                @if ($f->deskripsi)
                                    <p class="card-text text-muted small mb-0">{{ $f->deskripsi }}</p>
                                @endif
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        @empty
            <div class="text-center py-5 reveal">
                <span class="ikon-bulat ikon-besar mx-auto mb-3"><i class="bi bi-building" aria-hidden="true"></i></span>
                <p class="text-muted mb-0">Data fasilitas belum tersedia.</p>
            </div>
        @endforelse
    </div>
@endsection
