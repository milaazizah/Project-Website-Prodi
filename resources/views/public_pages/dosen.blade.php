@extends('layouts.app')

@section('title', 'Dosen Pengampu - Ilmu Kelautan Universitas Tadulako')

@section('content')

    <!-- ===== HEADER HALAMAN ===== -->
    <section class="hero hero-foto hero-foto-mini hero-gelombang position-relative section text-center overflow-hidden"
        style="--hero-img: url('{{ asset('asset/img/hero.jpg') }}')">
        <div class="container pb-4 position-relative">
            <h1 class="judul-hero fw-semibold anim-masuk">Dosen Program Studi</h1>
            <div class="accent-line mx-auto my-3 anim-masuk" style="--delay:.15s"></div>
            <p class="lead mb-0 mx-auto anim-masuk" style="max-width: 700px; --delay:.3s; opacity:.92;">
                Lebih dekat dengan tenaga pengajar Program Studi Ilmu Kelautan Universitas Tadulako.
            </p>
        </div>
        <svg class="gelombang" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#F4F9FB" d="M0,40 C240,80 480,0 720,30 C960,60 1200,70 1440,30 L1440,80 L0,80 Z"></path>
        </svg>
    </section>

    {{-- ===== GRID KARTU DOSEN ===== --}}
    <div class="container section">
        <div class="row g-4">
            @forelse($dosens as $dosen)
                <div class="col-12 col-sm-6 col-lg-3 reveal" style="--delay: {{ ($loop->index % 4) * 0.1 }}s;">
                    <article class="card h-100 border-0 shadow-sm card-hover dosen-kartu">

                        {{-- Foto besar --}}
                        <div class="dosen-foto">
                            <img src="{{ $dosen->foto_url ?? asset('storage/' . $dosen->foto) }}" alt="{{ $dosen->nama }}"
                                loading="lazy"
                                onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode($dosen->nama) }}&background=1D8FA6&color=fff&size=480';">
                            <span class="dosen-bidang">{{ $dosen->bidang_keahlian }}</span>
                        </div>

                        <div class="card-body d-flex flex-column text-center p-3 p-lg-4">
                            <h2 class="h6 card-title fw-bold text-navy mb-3">{{ $dosen->nama }}</h2>


                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12 text-center py-5 reveal">
                    <div class="ikon-bulat ikon-besar mx-auto mb-3">
                        <i class="bi bi-people" aria-hidden="true"></i>
                    </div>
                    <p class="text-muted mb-0">Belum ada data dosen yang tersedia.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- ===== STYLE KHUSUS HALAMAN INI ===== --}}
    <style>
        /* Cincin gradien di sekeliling foto */
        .foto-dosen {
            width: 122px;
            height: 122px;
            padding: 6px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--bs-ocean), var(--bs-navy));
            transition: transform .4s ease, box-shadow .4s ease;
        }

        .foto-dosen img {
            width: 100% !important;
            height: 100% !important;
            border: 3px solid #fff;
        }

        .card-hover:hover .foto-dosen {
            transform: scale(1.06) rotate(-4deg);
            box-shadow: 0 .5rem 1.25rem rgba(29, 143, 166, .35);
        }

        /* Kilau lembut yang lewat saat kartu di-hover */
        .kartu-aksen::after {
            content: "";
            position: absolute;
            top: 0;
            left: -75%;
            width: 50%;
            height: 100%;
            pointer-events: none;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, .45), transparent);
            transform: skewX(-20deg);
        }

        .kartu-aksen:hover::after {
            left: 125%;
            transition: left .8s ease;
        }

        /* Gelombang hero bergerak pelan (hanya jika animasi diizinkan) */
        @media (prefers-reduced-motion: no-preference) {
            .hero-gelombang .gelombang {
                animation: ombak 9s ease-in-out infinite alternate;
            }

            @keyframes ombak {
                from {
                    transform: translateX(0);
                }

                to {
                    transform: translateX(-2%);
                }
            }

            .hero-gelombang .gelombang {
                width: 104%;
                left: -2%;
            }
        }
    </style>
@endsection
