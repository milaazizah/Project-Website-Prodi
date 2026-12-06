@extends('layouts.app')

@section('title', 'Penjaminan Mutu - Ilmu Kelautan Universitas Tadulako')

@section('content')

    <section class="hero hero-foto hero-foto-mini hero-gelombang position-relative section text-center overflow-hidden"
        style="--hero-img: url('{{ asset('asset/img/hero.jpg') }}')">
        <div class="container pb-4 position-relative">
            <h1 class="judul-hero fw-semibold anim-masuk">Penjaminan Mutu</h1>
            <div class="accent-line mx-auto my-3 anim-masuk" style="--delay:.15s"></div>
            <p class="lead mb-0 mx-auto anim-masuk" style="max-width: 700px; --delay:.3s; opacity:.92;">
                Gugus Kendali Mutu (GKM) Program Studi Ilmu Kelautan Universitas Tadulako.
            </p>
        </div>
        <svg class="gelombang" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#F4F9FB" d="M0,40 C240,80 480,0 720,30 C960,60 1200,70 1440,30 L1440,80 L0,80 Z"></path>
        </svg>
    </section>


    <section id="selamat" class="section bg-light position-relative overflow-hidden">
        <i class="bi bi-water dekor-mengambang" aria-hidden="true"></i>

        <div class="container text-center position-relative">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="h3 text-primary fw-semibold mb-3 reveal">Tentang GKM</h2>
                    <div class="accent-line garis-tumbuh mx-auto mb-4 reveal" style="--delay:.1s"></div>
                    <p class="text-body-secondary lead mb-0 reveal" style="--delay:.2s">
                        Gugus Kendali Mutu (GKM) bertugas menjaga dan meningkatkan mutu penyelenggaraan
                        pendidikan di tingkat program studi melalui siklus penetapan, pelaksanaan,
                        evaluasi, pengendalian, dan peningkatan standar.
                    </p>
                </div>
            </div>


        </div>
    </section>


    <div class="container section">

        <!-- ===== ANGGOTA ===== -->
        @if ($pimpinan->isNotEmpty() || $anggota->isNotEmpty())
            <div class="mb-4 reveal">
                <h2 class="section-title h4 text-navy fw-bold">Susunan GKM</h2>
            </div>
            <div class="row g-4 mb-5 justify-content-center">
                @foreach ($pimpinan->concat($anggota) as $a)
                    <div class="col-12 col-sm-6 col-lg-3 reveal" style="--delay: {{ ($loop->index % 4) * 0.1 }}s;">
                        @include('public_pages.partials.kartu-gkm', [
                            'a' => $a,
                            'pimpinan' => $a->jabatan !== 'Anggota',
                        ])
                    </div>
                @endforeach
            </div>
        @endif

        <!-- ===== DOKUMEN MUTU ===== -->
        <div class="mb-4 reveal">
            <h2 class="section-title h4 text-navy fw-bold">Dokumen Mutu</h2>
        </div>

        @forelse($dokumen as $kategori => $items)
            <h3 class="riwayat-judul mb-3 reveal"><span class="teks-merah">//</span> {{ $kategori }}</h3>
            <div class="row g-3 mb-5">
                @foreach ($items as $d)
                    <div class="col-12 col-md-6 reveal" style="--delay: {{ ($loop->index % 2) * 0.1 }}s;">
                        <a href="{{ asset('storage/' . $d->file) }}" target="_blank" rel="noopener" class="dok-item h-100">
                            <span class="ikon-bulat"><i class="bi bi-file-earmark-pdf" aria-hidden="true"></i></span>
                            <span class="flex-grow-1 min-w-0">
                                <span class="d-block fw-semibold text-navy">{{ $d->judul }}</span>
                                @if ($d->deskripsi)
                                    <span class="d-block small text-muted">{{ $d->deskripsi }}</span>
                                @endif
                                <span class="d-block small text-muted mt-1">
                                    @if ($d->tahun)
                                        {{ $d->tahun }} &middot;
                                    @endif PDF &middot; {{ $d->ukuran }}
                                </span>
                            </span>
                            <i class="bi bi-download dok-unduh" aria-hidden="true"></i>
                        </a>
                    </div>
                @endforeach
            </div>
        @empty
            <div class="text-center py-5 reveal">
                <span class="ikon-bulat ikon-besar mx-auto mb-3"><i class="bi bi-file-earmark-check"
                        aria-hidden="true"></i></span>
                <p class="text-muted mb-0">Dokumen mutu belum tersedia.</p>
            </div>
        @endforelse
    </div>
@endsection
