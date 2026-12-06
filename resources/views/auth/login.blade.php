<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Login Admin - Ilmu Kelautan Untad</title>

    @if (file_exists(public_path('asset/img/LogoUntad.png')))
        <link rel="icon" href="{{ asset('asset/img/LogoUntad.png') }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body style="font-family:'Poppins',system-ui,sans-serif; background:linear-gradient(135deg,#0B3C5D,#146C84);">

    <main class="min-vh-100 d-flex align-items-center py-4">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-9 col-lg-10 col-xl-9">
                    <div class="card border-0 shadow-lg overflow-hidden rounded-4">
                        <div class="row g-0">

                            {{-- Panel kiri: identitas (disembunyikan di HP) --}}
                            <div class="col-lg-5 d-none d-lg-flex flex-column justify-content-center text-white p-5"
                                style="background:linear-gradient(160deg,#0B3C5D,#08283f); border-right:4px solid #F7C600;">
                                @if (file_exists(public_path('asset/img/LogoUntad.png')))
                                    <img src="{{ asset('asset/img/LogoUntad.png') }}" alt="Logo Universitas Tadulako"
                                        width="72" height="72"
                                        class="rounded-circle bg-white p-1 mb-4 object-fit-contain">
                                @endif
                                <h1 class="h3 fw-semibold mb-2">Panel Admin</h1>
                                <p class="mb-4 opacity-75">Program Studi Ilmu Kelautan<br>Universitas Tadulako</p>

                            </div>

                            {{-- Panel kanan: form --}}
                            <div class="col-lg-7 bg-white">
                                <div class="p-4 p-sm-5">
                                    <div class="d-lg-none text-center mb-4">
                                        @if (file_exists(public_path('asset/img/LogoUntad.jpg')))
                                            <img src="{{ asset('asset/img/LogoUntad.jpg') }}" alt=""
                                                width="60" height="60"
                                                class="rounded-circle mb-2 object-fit-contain">
                                        @endif
                                        <div class="fw-semibold text-primary">Panel Admin Ilmu Kelautan</div>
                                    </div>

                                    <h2 class="h4 fw-bold mb-1">Selamat Datang!</h2>
                                    <p class="text-secondary mb-4">Kelola konten website.</p>

                                    @if ($errors->any())
                                        <div class="alert alert-danger d-flex align-items-center small py-2"
                                            role="alert">
                                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                            <div>{{ $errors->first() }}</div>
                                        </div>
                                    @endif

                                    <form action="{{ route('login') }}" method="POST" novalidate>
                                        @csrf

                                        <div class="mb-3">
                                            <label for="username" class="form-label fw-semibold small">Username</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light"><i
                                                        class="bi bi-person"></i></span>
                                                <input type="text" id="username" name="username"
                                                    value="{{ old('username') }}"
                                                    class="form-control form-control-lg @error('username') is-invalid @enderror"
                                                    placeholder="Masukkan username" autocomplete="username" required
                                                    autofocus>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="password" class="form-label fw-semibold small">Kata
                                                sandi</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light"><i
                                                        class="bi bi-lock"></i></span>
                                                <input type="password" id="password" name="password"
                                                    class="form-control form-control-lg @error('password') is-invalid @enderror"
                                                    placeholder="Masukkan kata sandi" autocomplete="current-password"
                                                    required>
                                                <button class="btn btn-outline-secondary" type="button"
                                                    id="tampilSandi" aria-label="Tampilkan atau sembunyikan kata sandi">
                                                    <i class="bi bi-eye" id="ikonSandi"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold">
                                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                                        </button>
                                    </form>

                                    <div class="text-center mt-4">
                                        <a href="/" class="small text-decoration-none text-secondary">
                                            <i class="bi bi-arrow-left me-1"></i>Kembali ke website
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <p class="text-center text-white-50 small mt-3 mb-0">&copy; {{ date('Y') }} Program Studi Ilmu
                        Kelautan, Universitas Tadulako</p>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Tampilkan / sembunyikan kata sandi
        document.getElementById('tampilSandi').addEventListener('click', function() {
            const input = document.getElementById('password');
            const tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            document.getElementById('ikonSandi').className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    </script>
</body>

</html>
