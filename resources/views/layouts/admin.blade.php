<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin Panel') - Ilmu Kelautan Untad</title>

    @if (file_exists(public_path('asset/img/LogoUntad.png')))
        <link rel="icon" href="{{ asset('asset/img/LogoUntad.png') }}">
    @endif

    <script>
        document.documentElement.classList.add('js');
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}?v={{ filemtime(public_path('css/custom.css')) }}">
</head>

<body class="bg-light">

    <div class="d-lg-flex min-vh-100">

        {{-- ===== SIDEBAR ===== --}}
        <aside class="admin-sidebar flex-shrink-0">
            <div class="admin-brand d-flex align-items-center justify-content-between">
                <a href="{{ route('admin.dashboard') }}"
                    class="d-flex align-items-center gap-2 text-white text-decoration-none">
                    @if (file_exists(public_path('asset/img/LogoUntad.png')))
                        <img src="{{ asset('asset/img/LogoUntad.png') }}" alt="" width="36" height="36"
                            class="rounded-circle bg-white p-1 object-fit-contain">
                    @endif
                    <span class="fw-semibold letter-wide small">ADMIN PANEL</span>
                </a>
                <button class="btn btn-sm btn-outline-light d-lg-none" type="button" data-bs-toggle="collapse"
                    data-bs-target="#menuAdmin" aria-controls="menuAdmin" aria-expanded="false" aria-label="Buka menu">
                    <i class="bi bi-list fs-5" aria-hidden="true"></i>
                </button>
            </div>

            <nav id="menuAdmin" class="collapse d-lg-block" aria-label="Menu admin">
                <ul class="nav flex-column admin-menu">
                    <li>
                        <a href="{{ route('admin.dashboard') }}"
                            class="admin-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2" aria-hidden="true"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.akreditasi.index') }}"
                            class="admin-link {{ request()->routeIs('admin.akreditasi.*') ? 'active' : '' }}">
                            <i class="bi bi-patch-check" aria-hidden="true"></i> Akreditasi
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.berita.index') }}"
                            class="admin-link {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
                            <i class="bi bi-newspaper" aria-hidden="true"></i> Berita
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.dosen.index') }}"
                            class="admin-link {{ request()->routeIs('admin.dosen.*') ? 'active' : '' }}">
                            <i class="bi bi-people" aria-hidden="true"></i> Dosen
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.kurikulum.index') }}"
                            class="admin-link {{ request()->routeIs('admin.matakuliah.*') ? 'active' : '' }}">
                            <i class="bi bi-journal-bookmark" aria-hidden="true"></i> Kurikulum
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.fasilitas.index') }}"
                            class="admin-link {{ request()->routeIs('admin.fasilitas.*') ? 'active' : '' }}">
                            <i class="bi bi-building" aria-hidden="true"></i> Fasilitas
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.gkm.index') }}"
                            class="admin-link {{ request()->routeIs('admin.gkm.*') ? 'active' : '' }}">
                            <i class="bi bi-award" aria-hidden="true"></i> Anggota GKM
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.dokumen-mutu.index') }}"
                            class="admin-link {{ request()->routeIs('admin.dokumen-mutu.*') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-check" aria-hidden="true"></i> Dokumen Mutu
                        </a>
                    </li>

                </ul>

                <ul class="nav flex-column admin-menu-bawah">
                    <li>
                        <a href="{{ route('admin.profil.edit') }}"
                            class="admin-link {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
                            <i class="bi bi-person-gear" aria-hidden="true"></i> Pengaturan Akun
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/') }}" target="_blank" class="admin-link">
                            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Lihat Situs
                        </a>
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="form-logout">
                            @csrf
                            <button type="submit" class="admin-link w-100 border-0 bg-transparent text-start">
                                <i class="bi bi-box-arrow-left" aria-hidden="true"></i> Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
        </aside>

        {{-- ===== KONTEN ===== --}}
        <div class="flex-grow-1 min-w-0 admin-main">
            <header class="admin-topbar d-flex align-items-center justify-content-between">
                <div>
                    <h1 class="h5 fw-semibold text-navy mb-0">@yield('judul_halaman', 'Dashboard')</h1>
                    <nav aria-label="breadcrumb" class="d-none d-sm-block">
                        <small class="text-muted">@yield('subjudul', 'Program Studi Ilmu Kelautan')</small>
                    </nav>
                </div>
                <span class="small text-muted d-none d-md-inline">
                    <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>{{ now()->translatedFormat('d F Y') }}
                </span>
            </header>

            <main class="admin-konten">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Notifikasi berhasil
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: @json(session('success')),
                confirmButtonColor: '#0B3C5D',
                timer: 2500,
                timerProgressBar: true
            });
        @endif

        // Notifikasi validasi gagal
        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Periksa Kembali Data!',
                text: @json($errors->first()),
                confirmButtonColor: '#0B3C5D'
            });
        @endif

        // Konfirmasi hapus dan logout
        document.addEventListener('submit', function(e) {
            const form = e.target;

            // Konfirmasi hapus data
            if (form.classList.contains('form-hapus')) {
                e.preventDefault();

                const namaItem = form.dataset.nama || 'data ini';

                Swal.fire({
                    title: 'Konfirmasi Hapus',
                    text: `Yakin ingin menghapus ${namaItem}?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            }

            // Konfirmasi logout
            if (form.classList.contains('form-logout')) {
                e.preventDefault();

                Swal.fire({
                    title: 'Keluar dari Panel Admin?',
                    text: 'Sesi Anda akan diakhiri dan Anda perlu login kembali.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#0B3C5D',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, keluar',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            }
        });
    </script>

    @stack('scripts')
</body>

</html>
