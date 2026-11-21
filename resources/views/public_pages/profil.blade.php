@extends('layouts.app')

@section('title', 'Profil - Ilmu Kelautan Universitas Tadulako')

@section('content')

@php
    // DATA CONTOH (statis). Nanti diganti data dari database.
    $folder = 'asset/img/akreditasi/';

    $utama = [
        'judul'     => 'Akreditasi Sarjana Ilmu Kelautan (isi sesuai sertifikat)',
        'peringkat' => 'Baik',
        'tanggal'   => '17 Agustus 2025',
        'gambar'    => 'sertifikat-terbaru.jpg',
    ];

    $riwayat = [
        ['judul' => 'Akreditasi Sarjana Ilmu Kelautan (periode sebelumnya)', 'tanggal' => '11 Agustus 2020', 'gambar' => 'sertifikat-2020.jpg'],
        ['judul' => 'Akreditasi Sarjana Ilmu Kelautan (periode sebelumnya)', 'tanggal' => '20 Mei 2016',     'gambar' => 'sertifikat-2016.jpg'],
    ];

    // Cek apakah file gambar benar-benar ada
    $ada = fn ($file) => file_exists(public_path($folder . $file));
@endphp

<!-- ===== HEADER HALAMAN ===== -->
<section class="hero hero-foto hero-foto-mini hero-gelombang position-relative section text-center overflow-hidden"
         style="--hero-img: url('{{ asset('asset/img/hero.jpg') }}')">
    <div class="container pb-4 position-relative">
        <h1 class="judul-hero fw-semibold anim-masuk">Profil Program Studi Ilmu Kelautan</h1>
        <div class="accent-line mx-auto my-3 anim-masuk" style="--delay:.15s"></div>
        <p class="lead mb-0 mx-auto anim-masuk" style="max-width: 700px; --delay:.3s; opacity:.92;">
            Mengenal lebih dekat sejarah, visi, misi, dan tata kelola departemen di bawah naungan Universitas Tadulako.
        </p>
    </div>
    <svg class="gelombang" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
        <path fill="#F4F9FB" d="M0,40 C240,80 480,0 720,30 C960,60 1200,70 1440,30 L1440,80 L0,80 Z"></path>
    </svg>
</section>

<div class="container section">

    <!-- ===== SEJARAH & VISI MISI ===== -->
    <div class="row g-4 mb-4 mb-lg-5">
        <div class="col-md-6 reveal">
            <div class="card h-100 shadow-sm border-0 p-4 kartu-aksen card-hover">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="ikon-bulat"><i class="bi bi-clock-history" aria-hidden="true"></i></span>
                    <h2 class="h4 text-navy fw-bold mb-0">Sejarah Singkat</h2>
                </div>
                <p class="text-secondary mb-0" style="line-height:1.8;">
                    Program Studi Ilmu Kelautan Universitas Tadulako didirikan untuk menjawab tantangan dan menggali potensi besar kemaritiman di kawasan timur Indonesia. Berkomitmen dalam mencetak lulusan yang handal di bidang riset, konservasi, dan teknologi kelautan yang berdaya saing.
                </p>
            </div>
        </div>

        <div class="col-md-6 reveal" style="--delay:.15s">
            <div class="card h-100 shadow-sm border-0 p-4 kartu-aksen card-hover">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="ikon-bulat"><i class="bi bi-compass" aria-hidden="true"></i></span>
                    <h2 class="h4 text-navy fw-bold mb-0">Visi &amp; Misi</h2>
                </div>

                <h3 class="fw-bold text-ocean fs-6 text-uppercase letter-wide mb-2">Visi</h3>
                <p class="text-secondary small blok-visi fst-italic mb-4">
                    "Menjadi program studi yang unggul dan inovatif dalam pengembangan ilmu pengetahuan dan teknologi kelautan berbasis wilayah kepulauan dan pesisir."
                </p>

                <h3 class="fw-bold text-ocean fs-6 text-uppercase letter-wide mb-2">Misi</h3>
                <ul class="list-unstyled text-secondary small mb-0">
                    <li class="d-flex gap-2 mb-2 reveal" style="--delay:.3s">
                        <i class="bi bi-check-circle-fill text-ocean flex-shrink-0 mt-1" aria-hidden="true"></i>
                        <span>Menyelenggarakan pendidikan tinggi kelautan yang berkualitas dan profesional.</span>
                    </li>
                    <li class="d-flex gap-2 mb-2 reveal" style="--delay:.45s">
                        <i class="bi bi-check-circle-fill text-ocean flex-shrink-0 mt-1" aria-hidden="true"></i>
                        <span>Mengembangkan riset kolaboratif di bidang kelautan dan pesisir yang solutif.</span>
                    </li>
                    <li class="d-flex gap-2 reveal" style="--delay:.6s">
                        <i class="bi bi-check-circle-fill text-ocean flex-shrink-0 mt-1" aria-hidden="true"></i>
                        <span>Melaksanakan pengabdian kepada masyarakat berbasis potensi bahari lokal.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- ===== AKREDITASI PROGRAM STUDI ===== -->
    <div class="mt-5 mb-4 reveal">
        <h2 class="section-title h2 fw-semibold text-navy">
            Akreditasi <span class="teks-merah">Program Studi</span>
        </h2>
    </div>

    <!-- Sertifikat utama -->
    <figure class="sertifikat-utama mb-5 reveal">
        @if($ada($utama['gambar']))
            <button type="button" class="sertifikat-btn"
                    data-sertifikat="{{ asset($folder . $utama['gambar']) }}"
                    data-judul="{{ $utama['judul'] }}"
                    aria-label="Perbesar {{ $utama['judul'] }}">
                <img src="{{ asset($folder . $utama['gambar']) }}" alt="{{ $utama['judul'] }}">
                <span class="sertifikat-zoom"><i class="bi bi-zoom-in" aria-hidden="true"></i></span>
            </button>
        @else
            <div class="sertifikat-kosong"><i class="bi bi-patch-check" aria-hidden="true"></i><span>Sertifikat belum diunggah</span></div>
        @endif

        <figcaption class="text-center mt-3">
            <div class="fw-semibold text-navy">{{ $utama['judul'] }}</div>
            <span class="akreditasi-lencana akreditasi-nilai my-2">Peringkat {{ $utama['peringkat'] }}</span>
            <div class="small text-muted">{{ $utama['tanggal'] }}</div>
        </figcaption>
    </figure>

    <!-- Riwayat akreditasi -->
    <h3 class="riwayat-judul mb-4 reveal"><span class="teks-merah">//</span> Riwayat Akreditasi Prodi</h3>
    <div class="row g-4 mb-5 justify-content-center sertifikat-grid">
        @foreach($riwayat as $r)
        <div class="col-12 col-sm-6 col-lg-4 reveal" style="--delay: {{ ($loop->index % 3) * 0.1 }}s;">
            <figure class="sertifikat-kartu h-100 mb-0">
                @if($ada($r['gambar']))
                    <button type="button" class="sertifikat-btn"
                            data-sertifikat="{{ asset($folder . $r['gambar']) }}"
                            data-judul="{{ $r['judul'] }}"
                            aria-label="Perbesar {{ $r['judul'] }}">
                        <img src="{{ asset($folder . $r['gambar']) }}" alt="{{ $r['judul'] }}" loading="lazy">
                        <span class="sertifikat-zoom"><i class="bi bi-zoom-in" aria-hidden="true"></i></span>
                    </button>
                @else
                    <div class="sertifikat-kosong"><i class="bi bi-patch-check" aria-hidden="true"></i><span>Sertifikat belum diunggah</span></div>
                @endif
                <figcaption class="text-center mt-3">
                    <div class="fw-semibold text-ocean small">{{ $r['judul'] }}</div>
                    <div class="small text-muted mt-1">{{ $r['tanggal'] }}</div>
                </figcaption>
            </figure>
        </div>
        @endforeach
    </div>

</div>

<!-- Jendela perbesar sertifikat -->
<div class="modal fade" id="modalSertifikat" tabindex="-1" aria-labelledby="judulSertifikat" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header">
                <h2 class="modal-title h6" id="judulSertifikat"></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center p-2 p-md-3">
                <img src="" alt="" id="gambarSertifikat" class="img-fluid">
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = new bootstrap.Modal(document.getElementById('modalSertifikat'));
        document.querySelectorAll('.sertifikat-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const img = document.getElementById('gambarSertifikat');
                img.src = btn.dataset.sertifikat;
                img.alt = btn.dataset.judul;
                document.getElementById('judulSertifikat').textContent = btn.dataset.judul;
                modal.show();
            });
        });
    });
</script>
@endpush