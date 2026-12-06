@extends('layouts.app')

@section('title', 'Akademik - Ilmu Kelautan Universitas Tadulako')

@section('content')

    @php
        // Semester yang terbuka saat halaman dibuka.
        // 0 = semua tertutup. Isi angka (misalnya 1) untuk membuka semester itu.
        // Link /akademik?semester=4 akan membuka semester 4.
        $semesterAktif = (int) request('semester', 0);
    @endphp

    <!-- ===== HEADER HALAMAN ===== -->
    <section class="hero hero-foto hero-foto-mini hero-gelombang position-relative section text-center overflow-hidden"
        style="--hero-img: url('{{ asset('asset/img/hero.jpg') }}')">
        <div class="container pb-4 position-relative">
            <h1 class="judul-hero fw-semibold anim-masuk">Kurikulum &amp; Panduan Akademik</h1>
            <div class="accent-line mx-auto my-3 anim-masuk" style="--delay:.15s"></div>
            <p class="lead mb-0 mx-auto anim-masuk" style="max-width: 700px; --delay:.3s; opacity:.92;">
                Daftar mata kuliah Program Studi Ilmu Kelautan yang disusun per semester.
            </p>
        </div>
        <svg class="gelombang" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#F4F9FB" d="M0,40 C240,80 480,0 720,30 C960,60 1200,70 1440,30 L1440,80 L0,80 Z"></path>
        </svg>
    </section>

    <div class="container section">

        <!-- ===== KURIKULUM PER SEMESTER (ACCORDION) ===== -->
        @if (empty($semesters))
            <div class="text-center py-5 mb-5 reveal">
                <span class="ikon-bulat ikon-besar mx-auto mb-3"><i class="bi bi-journal-bookmark"
                        aria-hidden="true"></i></span>
                <p class="text-muted mb-0">Data kurikulum belum tersedia.</p>
            </div>
        @else
            <div id="akordeonSemester" class="d-flex flex-column gap-3 mb-5">
                @foreach ($semesters as $no => $matkuls)
                    @php
                        $totalSks = array_sum(array_column($matkuls, 'sks'));
                        $terbuka = $no == $semesterAktif;
                    @endphp

                    <div class="sem-item reveal" style="--delay: {{ $loop->index * 0.1 }}s;">
                        <button class="sem-btn {{ $terbuka ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse"
                            data-bs-target="#semester-{{ $no }}" aria-expanded="{{ $terbuka ? 'true' : 'false' }}"
                            aria-controls="semester-{{ $no }}">
                            <span class="sem-judul">SEMESTER {{ $no }}</span>
                            <span class="sem-meta">
                                <span class="sem-info d-none d-sm-inline">{{ count($matkuls) }} mata kuliah</span>
                                <span class="sem-total">{{ $totalSks }} SKS</span>
                                <i class="bi bi-chevron-down sem-chevron" aria-hidden="true"></i>
                            </span>
                        </button>

                        <div id="semester-{{ $no }}" class="collapse {{ $terbuka ? 'show' : '' }}"
                            data-bs-parent="#akordeonSemester">
                            <div class="sem-body">
                                <div class="sem-tabel table-responsive">
                                    <table class="table align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>Mata Kuliah</th>
                                                <th>Kode</th>
                                                <th class="text-center">SKS</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($matkuls as $mk)
                                                <tr style="--i: {{ $loop->index }};">
                                                    <td>{{ $mk['nama'] }}</td>
                                                    <td class="text-secondary">{{ $mk['kode'] }}</td>
                                                    <td class="text-center"><span
                                                            class="badge-sks">{{ $mk['sks'] }}</span></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="2" class="fw-semibold text-end">Total SKS</td>
                                                <td class="text-center fw-bold">{{ $totalSks }}</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif


    </div>
@endsection
