@extends('layouts.app')

@section('title', 'Beranda - Ilmu Kelautan Universitas Tadulako')

@section('content')

@php
    // Gelembung udara di hero: x = posisi kiri, s = ukuran, d = durasi, w = jeda mulai
    $gelembung = [
        ['x' => '6%',  's' => '18px', 'd' => '11s', 'w' => '0s'],
        ['x' => '15%', 's' => '34px', 'd' => '15s', 'w' => '3s'],
        ['x' => '28%', 's' => '14px', 'd' => '10s', 'w' => '6s'],
        ['x' => '41%', 's' => '26px', 'd' => '13s', 'w' => '1.5s'],
        ['x' => '57%', 's' => '16px', 'd' => '12s', 'w' => '7s'],
        ['x' => '70%', 's' => '38px', 'd' => '16s', 'w' => '2s'],
        ['x' => '82%', 's' => '20px', 'd' => '11s', 'w' => '5s'],
        ['x' => '93%', 's' => '28px', 'd' => '14s', 'w' => '8s'],
    ];

    // Foto bagian sejarah: simpan di public/asset/img/hero.jpg
    $fotoSejarah = 'asset/img/hero.jpg';
    $adaFoto = file_exists(public_path($fotoSejarah));

    // Tiga fokus prodi (diambil dari misi prodi)
    $fokus = [
        ['ikon' => 'bi-mortarboard-fill', 'judul' => 'Pendidikan', 'teks' => 'Pendidikan tinggi kelautan yang berkualitas dan profesional.'],
        ['ikon' => 'bi-search',           'judul' => 'Riset',      'teks' => 'Riset kolaboratif di bidang kelautan dan pesisir yang solutif.'],
        ['ikon' => 'bi-people-fill',      'judul' => 'Pengabdian', 'teks' => 'Pengabdian kepada masyarakat berbasis potensi bahari lokal.'],
    ];
@endphp

<!-- ===== HERO ===== -->
<section class="hero-foto hero-gelombang section position-relative overflow-hidden"
         style="--hero-img: url('{{ asset('asset/img/hero.jpg') }}')">

    @foreach($gelembung as $g)
        <span class="gelembung" aria-hidden="true"
              style="--x: {{ $g['x'] }}; --s: {{ $g['s'] }}; --d: {{ $g['d'] }}; --w: {{ $g['w'] }};"></span>
    @endforeach

    <div class="container px-4 position-relative">
        <div class="row justify-content-center text-center">
            <div class="col-lg-10">
                <h1 class="judul-hero fw-semibold mb-3 anim-masuk">Menjelajahi Potensi Bahari, Membangun Masa Depan Unggul</h1>
                <div class="accent-line mx-auto mb-4 anim-masuk" style="--delay:.2s"></div>
                <p class="lead mb-0 text-white opacity-90 mx-auto anim-masuk" style="max-width: 700px; --delay:.35s;">
                    Program Studi Ilmu Kelautan Universitas Tadulako
                </p>
            </div>
        </div>
    </div>

    <a href="#selamat" class="scroll-cue d-none d-md-grid" aria-label="Gulir ke bawah">
        <i class="bi bi-chevron-double-down" aria-hidden="true"></i>
    </a>

    <svg class="gelombang" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,40 C240,80 480,0 720,40 C960,80 1200,0 1440,40 L1440,80 L0,80 Z" fill="#F4F9FB"/>
    </svg>
</section>

<!-- ===== SELAMAT DATANG ===== -->
<section id="selamat" class="section bg-light position-relative overflow-hidden">
    <i class="bi bi-water dekor-mengambang" aria-hidden="true"></i>

    <div class="container text-center position-relative">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="h3 text-primary fw-semibold mb-3 reveal">Selamat Datang di Prodi Ilmu Kelautan</h2>
                <div class="accent-line garis-tumbuh mx-auto mb-4 reveal" style="--delay:.1s"></div>
                <p class="text-body-secondary lead mb-0 reveal" style="--delay:.2s">
                    Menjadi pusat unggulan dalam pendidikan dan riset kelautan di kawasan Wallacea, menghasilkan lulusan yang kompeten, inovatif, dan berkarakter.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ===== SEJARAH PROGRAM STUDI ===== -->
<section class="section bg-white position-relative overflow-hidden">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">

            <!-- Foto -->
            <div class="col-lg-6 reveal reveal-kiri">
                <div class="sejarah-foto">
                    @if($adaFoto)
                        <img src="{{ asset($fotoSejarah) }}" alt="Kegiatan Program Studi Ilmu Kelautan Universitas Tadulako" loading="lazy">
                    @else
                        <div class="sejarah-foto-kosong">
                            <i class="bi bi-image" aria-hidden="true"></i>
                            <span>Foto belum diunggah</span>
                        </div>
                    @endif
                    
                </div>
            </div>

            <!-- Teks -->
            <div class="col-lg-6 reveal reveal-kanan" style="--delay:.15s">
                <span class="label-bagian"><i class="bi bi-clock-history me-1" aria-hidden="true"></i>Sejarah Program Studi</span>
                <h2 class="section-title h3 fw-semibold text-navy mt-2 mb-4">Berawal dari Potensi Besar Maritim Indonesia Timur</h2>
                <p class="text-secondary mb-4" style="line-height:1.85;">
                    Program Studi Ilmu Kelautan Universitas Tadulako didirikan untuk menjawab tantangan dan menggali potensi besar kemaritiman di kawasan timur Indonesia. Berkomitmen dalam mencetak lulusan yang handal di bidang riset, konservasi, dan teknologi kelautan yang berdaya saing.
                </p>
                <a href="/profil" class="btn btn-outline-primary px-4 btn-panah">
                    Selengkapnya tentang Prodi <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        <!-- Tiga fokus prodi -->
        <div class="row g-4 mt-4 mt-lg-5">
            @foreach($fokus as $f)
            <div class="col-md-4 reveal" style="--delay: {{ $loop->index * 0.15 }}s;">
                <div class="fokus-kartu h-100 p-4 card-hover">
                    <span class="ikon-bulat mb-3"><i class="bi {{ $f['ikon'] }}" aria-hidden="true"></i></span>
                    <h3 class="h5 fw-semibold text-navy mb-2">{{ $f['judul'] }}</h3>
                    <p class="text-secondary small mb-0">{{ $f['teks'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection