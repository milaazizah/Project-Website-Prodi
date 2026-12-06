@extends('layouts.app')

@section('title', 'Kontak & Pendaftaran - Ilmu Kelautan Untad')

@section('content')

    <!-- ===== HEADER HALAMAN ===== -->
    <section class="hero hero-foto hero-foto-mini hero-gelombang position-relative section text-center overflow-hidden"
        style="--hero-img: url('{{ asset('asset/img/hero.jpg') }}')">
        <div class="container pb-4 position-relative">
            <h1 class="judul-hero fw-semibold anim-masuk">Kontak Program Studi</h1>
            <div class="accent-line mx-auto my-3 anim-masuk" style="--delay:.15s"></div>
            <p class="lead mb-0 mx-auto anim-masuk" style="max-width: 700px; --delay:.3s; opacity:.92;">
                Hubungi Program Studi Ilmu Kelautan Universitas Tadulako melalui informasi kontak dan kunjungi lokasi
                sekretariat kami.
            </p>
        </div>
        <svg class="gelombang" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#F4F9FB" d="M0,40 C240,80 480,0 720,30 C960,60 1200,70 1440,30 L1440,80 L0,80 Z"></path>
        </svg>
    </section>

    <div class="container section">
        <div class="row g-4">

            {{-- ===== INFORMASI KONTAK & PENDAFTARAN ===== --}}
            <div class="col-lg-6 reveal">
                <div class="card border-0 shadow-sm h-100 kartu-aksen p-4">
                    <h3 class="section-title text-navy fw-bold mb-4">Sekretariat Prodi</h3>

                    <div class="kontak-item d-flex align-items-start gap-3 mb-3">
                        <div class="ikon-bulat"><i class="bi bi-geo-alt"></i></div>
                        <div>
                            <div class="kontak-label">Alamat</div>
                            <div class="text-secondary">Jalan Soekarno Hatta Kilometer 9 Tondo, Mantikulore, Palu 94119
                            </div>
                        </div>
                    </div>

                    <div class="kontak-item d-flex align-items-start gap-3 mb-3">
                        <div class="ikon-bulat"><i class="bi bi-envelope"></i></div>
                        <div>
                            <div class="kontak-label">Email</div>
                            <a href="mailto:ilmukelautanuntad@gmail.com"
                                class="text-secondary text-decoration-none kontak-link">
                                ilmukelautanuntad@gmail.com
                            </a>
                        </div>
                    </div>

                    <div class="kontak-item d-flex align-items-start gap-3 mb-4">
                        <div class="ikon-bulat"><i class="bi bi-share" aria-hidden="true"></i></div>
                        <div>
                            <div class="kontak-label">Media Sosial</div>
                            <div class="d-flex flex-column align-items-start gap-2 mt-1" translate="no">
                                <a href="https://www.instagram.com/ilmukelautan.untad" target="_blank"
                                    rel="noopener noreferrer" class="sosmed-btn sosmed-ig"
                                    aria-label="Instagram @ilmukelautan.untad">
                                    <i class="bi bi-instagram" aria-hidden="true"></i>
                                    <span>@ilmukelautan.untad</span>
                                </a>
                                <a href="https://www.facebook.com/share/19s8xGumCr/" target="_blank"
                                    rel="noopener noreferrer" class="sosmed-btn sosmed-fb"
                                    aria-label="Facebook Ilmu Kelautan Untad">
                                    <i class="bi bi-facebook" aria-hidden="true"></i>
                                    <span>Ilmu Kelautan Untad</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                </div>
            </div>

            {{-- ===== GOOGLE MAPS ===== --}}
            <div class="col-lg-6 reveal" style="--delay: .15s;">
                <div class="card border-0 shadow-sm h-100 p-2 peta-card">
                    <div class="peta-wrap">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.3931861240744!2d119.89111877448013!3d-0.8364268352988742!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d8be942bc0a6703%3A0xf8a9048c767a7489!2sTadulako%20University!5e0!3m2!1sen!2sid!4v1794030319864!5m2!1sen!2sid"
                            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="strict-origin-when-cross-origin"></iframe>

                        <span class="peta-label">
                            <i class="bi bi-geo-alt-fill"></i> Kampus Bumi Tadulako Tondo
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ===== STYLE KHUSUS HALAMAN INI ===== --}}
    <style>
        /* ---- Daftar kontak ---- */
        .kontak-item {
            padding: .5rem;
            margin-inline: -.5rem;
            border-radius: .75rem;
            transition: background-color .25s, transform .25s;
        }

        .kontak-item:hover {
            background: #F4F9FB;
            transform: translateX(4px);
        }

        .kontak-item:hover .ikon-bulat {
            background: var(--bs-ocean);
            color: #fff;
            transform: rotate(-8deg) scale(1.08);
        }

        .kontak-label {
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--ocean-gelap);
        }

        .kontak-link {
            transition: color .2s;
        }

        .kontak-link:hover {
            color: var(--bs-navy) !important;
            text-decoration: underline !important;
        }

        /* ---- Tombol PMB ---- */
        .btn-pmb .panah {
            display: inline-block;
            transition: transform .25s ease;
        }

        .btn-pmb:hover .panah {
            transform: translateX(6px);
        }

        /* ---- Peta ---- */
        .peta-card {
            overflow: hidden;
        }

        .peta-wrap {
            position: relative;
            height: 100%;
            min-height: 380px;
            border-radius: calc(var(--bs-border-radius) - .25rem);
            overflow: hidden;
        }

        .peta-wrap iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }

        .peta-label {
            position: absolute;
            top: .75rem;
            left: .75rem;
            pointer-events: none;
            padding: .4rem .9rem;
            border-radius: 999px;
            background: rgba(11, 60, 93, .9);
            color: #fff;
            font-size: .8rem;
            font-weight: 500;
            box-shadow: 0 .25rem .75rem rgba(0, 0, 0, .2);
        }

        .peta-label i {
            color: var(--bs-untad-gold);
            margin-right: .25rem;
        }

        /* ---- Animasi (hanya jika diizinkan) ---- */
        @media (prefers-reduced-motion: no-preference) {

            /* Denyut halus pada tombol PMB agar menarik perhatian */
            .btn-pmb {
                animation: denyut 2.8s ease-in-out infinite;
            }

            .btn-pmb:hover {
                animation: none;
            }

            @keyframes denyut {

                0%,
                100% {
                    box-shadow: 0 0 0 0 rgba(214, 40, 40, .45);
                }

                50% {
                    box-shadow: 0 0 0 .7rem rgba(214, 40, 40, 0);
                }
            }

            /* Gelombang hero bergerak pelan */
            .hero-gelombang .gelombang {
                width: 104%;
                left: -2%;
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
        }
    </style>
@endsection
