<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ilmu Kelautan - Universitas Tadulako')</title>

    <meta name="description"
        content="Program Studi Ilmu Kelautan Universitas Tadulako: profil, kurikulum, dosen, dan informasi pendaftaran.">
    <meta name="theme-color" content="#0B3C5D">
    @if (file_exists(public_path('asset/img/LogoUntad.png')))
        <link rel="icon" href="{{ asset('asset/img/LogoUntad.png') }}">
    @endif

    <!-- Aktifkan mode animasi hanya jika JavaScript berjalan (harus paling awal) -->
    <script>
        document.documentElement.classList.add('js');
    </script>


    <!-- Font Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS CDN dan ikon -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS kustom (harus setelah Bootstrap), versi otomatis agar tidak tertahan cache -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}?v={{ filemtime(public_path('css/custom.css')) }}">

    @stack('styles')
</head>

<body class="d-flex flex-column min-vh-100 bg-light">

    <!-- Lewati ke konten (untuk pengguna keyboard dan pembaca layar) -->
    <a href="#konten" class="visually-hidden-focusable position-absolute p-2 bg-white" style="z-index: 2000;">Lewati ke
        konten</a>

    <!-- Navbar Responsif Bootstrap -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-navy sticky-top shadow-sm navbar-untad" id="navbarUtama">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="/">
                @if (file_exists(public_path('asset/img/LogoUntad.png')))
                    <img src="{{ asset('asset/img/LogoUntad.png') }}" alt="Logo Universitas Tadulako" width="38"
                        height="38">
                @endif
                <span translate="no" class="notranslate">ILMU KELAUTAN UNTAD</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-lg-center">
                    <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active' : '' }}"
                            href="/">Beranda</a></li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->is('profil*', 'fasilitas*', 'mutu*') ? 'active' : '' }}"
                            href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Tentang
                            Prodi</a>
                        <ul class="dropdown-menu dropdown-menu-lg-end menu-untad">
                            <li><a class="dropdown-item {{ request()->is('profil*') ? 'active' : '' }}"
                                    href="/profil">Profil Prodi</a></li>
                            <li><a class="dropdown-item {{ request()->is('fasilitas*') ? 'active' : '' }}"
                                    href="/fasilitas">Fasilitas</a></li>
                            <li><a class="dropdown-item {{ request()->is('mutu*') ? 'active' : '' }}"
                                    href="/mutu">Penjaminan Mutu</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->is('akademik*', 'dosen*') ? 'active' : '' }}"
                            href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Akademik</a>
                        <ul class="dropdown-menu dropdown-menu-lg-end menu-untad">
                            <li><a class="dropdown-item {{ request()->is('akademik*') ? 'active' : '' }}"
                                    href="/akademik">Kurikulum</a></li>
                            <li><a class="dropdown-item {{ request()->is('dosen*') ? 'active' : '' }}"
                                    href="/dosen">Dosen</a></li>
                        </ul>
                    </li>

                    <li class="nav-item"><a class="nav-link {{ request()->is('berita*') ? 'active' : '' }}"
                            href="/berita">Berita</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('kontak*') ? 'active' : '' }}"
                            href="/kontak">Kontak</a></li>

                    <!-- Pilihan bahasa -->
                    <li class="nav-item ms-lg-3 my-2 my-lg-0">
                        <div class="bahasa-pilih notranslate" translate="no" role="group"
                            aria-label="Bahasa / Language">
                            <button type="button" data-bahasa="id">ID</button>
                            <button type="button" data-bahasa="en">EN</button>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main id="konten" class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer-untad text-white pt-5 pb-3">
        <div class="container">
            <div class="row g-4 pb-4">
                <div class="col-md-6">
                    <h2 class="h6 fw-semibold text-uppercase letter-wide mb-2">Program Studi Ilmu Kelautan</h2>
                    <div class="accent-line mb-3"></div>
                    <p class="small mb-3 opacity-75">Universitas Tadulako</p>
                    <ul class="list-unstyled small mb-0 opacity-75">
                        <li class="d-flex gap-2 mb-2">
                            <i class="bi bi-geo-alt-fill flex-shrink-0" aria-hidden="true"></i>
                            <span>Jalan Soekarno Hatta Kilometer 9 Tondo, Mantikulore, Palu 94119</span>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="bi bi-envelope-fill flex-shrink-0" aria-hidden="true"></i>
                            <a href="mailto:ilmukelautanuntad@gmail.com" class="footer-link"
                                translate="no">ilmukelautanuntad@gmail.com</a>
                        </li>
                    </ul>
                </div>
                <div class="col-6 col-md-3">
                    <h2 class="h6 fw-semibold text-uppercase letter-wide mb-3">Menu</h2>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-2"><a href="/" class="footer-link">Beranda</a></li>
                        <li class="mb-2"><a href="/profil" class="footer-link">Profil</a></li>
                        <li class="mb-2"><a href="/akademik" class="footer-link">Akademik</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-3">
                    <h2 class="h6 fw-semibold text-uppercase letter-wide mb-3">Informasi</h2>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-2"><a href="/dosen" class="footer-link">Dosen dan Tendik</a></li>
                        <li class="mb-2"><a href="/fasilitas" class="footer-link">Fasilitas</a></li>
                        <li class="mb-2"><a href="/berita" class="footer-link">Berita</a></li>
                        <li class="mb-2"><a href="/kontak" class="footer-link">Kontak</a></li>
                    </ul>
                </div>
            </div>
            <hr class="border-light opacity-25 my-0">
            <p class="mb-0 small text-center pt-3 opacity-75">&copy; {{ date('Y') }} Program Studi Ilmu Kelautan,
                Universitas Tadulako.</p>
            <!-- Informasi Pengembang -->
            <p class="mb-0 text-center mt-2" style="font-size: 11px; opacity: 0.65;">
                Website dikembangkan oleh
                <span class="fw-semibold text-white">Mila Azizah</span>
                &middot;
                <a href="https://wa.me/6282287195287" target="_blank" rel="noopener noreferrer" class="footer-link">
                    Jasa Pembuatan Website
                </a>
            </p>
        </div>
    </footer>

    <!-- Tombol kembali ke atas -->
    <button type="button" id="tombolAtas" class="tombol-atas" aria-label="Kembali ke atas">
        <i class="bi bi-arrow-up" aria-hidden="true"></i>
    </button>

    <!-- Bootstrap 5 JS Bundle CDN (hanya sekali, di sini) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script tambahan dari tiap halaman (@push('scripts')) -->
        @stack('scripts')

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // 1. Animasi muncul saat di-scroll
                const items = document.querySelectorAll('.reveal');
                if ('IntersectionObserver' in window) {
                    const pengamat = new IntersectionObserver(function(entries) {
                        entries.forEach(function(entry) {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('terlihat');
                                pengamat.unobserve(entry.target);
                            }
                        });
                    }, {
                        threshold: 0.15
                    });
                    items.forEach(function(el) {
                        pengamat.observe(el);
                    });
                } else {
                    items.forEach(function(el) {
                        el.classList.add('terlihat');
                    });
                }

                // 2. Navbar berubah saat halaman di-scroll, dan tombol kembali ke atas
                const navbar = document.getElementById('navbarUtama');
                const tombolAtas = document.getElementById('tombolAtas');

                function saatScroll() {
                    const turun = window.scrollY > 40;
                    navbar.classList.toggle('navbar-scrolled', turun);
                    tombolAtas.classList.toggle('tampil', window.scrollY > 400);
                }
                window.addEventListener('scroll', saatScroll, {
                    passive: true
                });
                saatScroll();

                tombolAtas.addEventListener('click', function() {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            });
        </script>

        <!-- Google Translate (disembunyikan, dikendalikan tombol ID | EN) -->
        <div id="google_translate_element" style="position:absolute;left:-9999px;" aria-hidden="true"></div>
        <script>
            function googleTranslateElementInit() {
                new google.translate.TranslateElement({
                    pageLanguage: 'id',
                    includedLanguages: 'id,en',
                    autoDisplay: false
                }, 'google_translate_element');
            }
        </script>
        <script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" defer></script>

        <script>
            (function() {
                function bacaCookie() {
                    const m = document.cookie.match(/(?:^|; )googtrans=([^;]*)/);
                    return m ? decodeURIComponent(m[1]) : '';
                }

                function hapusCookie() {
                    const host = location.hostname;
                    ['', '; domain=' + host, '; domain=.' + host].forEach(function(d) {
                        document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/' + d;
                    });
                }

                function setBahasa(lang) {
                    hapusCookie();
                    if (lang === 'en') {
                        document.cookie = 'googtrans=/id/en; path=/';
                    }
                    location.reload();
                }

                const aktif = bacaCookie().endsWith('/en') ? 'en' : 'id';
                document.querySelectorAll('.bahasa-pilih [data-bahasa]').forEach(function(btn) {
                    if (btn.dataset.bahasa === aktif) btn.classList.add('aktif');
                    btn.addEventListener('click', function() {
                        setBahasa(btn.dataset.bahasa);
                    });
                });
            })();
        </script>
    </body>

    </html>
