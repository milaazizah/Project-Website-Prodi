@extends('layouts.app')

@section('title', 'Profil - Ilmu Kelautan Universitas Tadulako')

@section('content')

    @php
        $misi = [
            'Menyelenggarakan pendidikan berkualitas pada bidang eksplorasi, konservasi dan mitigasi lingkungan laut yang berkelanjutan guna menghasilkan pembelajar yang kompeten dan adaptif.',
            'Mengembangkan riset inovatif dalam bidang eksplorasi, konservasi dan mitigasi lingkungan laut yang unggul untuk mendukung pengelolaan sumber daya kelautan yang bereputasi internasional.',
            'Melaksanakan pengabdian kepada masyarakat melalui penerapan ilmu kelautan berkelanjutan yang berbasis pada kebutuhan masyarakat pesisir dan pulau-pulau kecil.',
            'Membangun kemitraan kolaboratif dengan berbagai institusi guna mengoptimalkan pelaksanaan tridharma perguruan tinggi dan pengelolaan lingkungan laut berkelanjutan.',
        ];
    @endphp

    <!-- ===== HEADER ===== -->
    <section class="hero hero-foto hero-foto-mini hero-gelombang position-relative section text-center overflow-hidden"
        style="--hero-img: url('{{ asset('asset/img/hero.jpg') }}')">
        <div class="container pb-4 position-relative">
            <h1 class="judul-hero fw-semibold anim-masuk">Profil Program Studi Ilmu Kelautan</h1>
            <div class="accent-line mx-auto my-3 anim-masuk" style="--delay:.15s"></div>
            <p class="lead mb-0 mx-auto anim-masuk" style="max-width:700px; --delay:.3s; opacity:.92;">
                Mengenal lebih dekat sejarah, visi, misi, dan akreditasi program studi.
            </p>
        </div>
        <svg class="gelombang" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#F4F9FB" d="M0,40 C240,80 480,0 720,30 C960,60 1200,70 1440,30 L1440,80 L0,80 Z"></path>
        </svg>
    </section>

    <!-- ===== SEJARAH ===== -->
    <section class="section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <span class="label-bagian reveal"><i class="bi bi-clock-history me-1" aria-hidden="true"></i>Sejarah
                        Singkat</span>
                    <h2 class="section-title h3 fw-semibold text-navy mt-2 mb-4 reveal" style="--delay:.1s">Mengenal Lebih
                        Dekat Program Studi Ilmu Kelautan Universitas Tadulako</h2>

                    <p class="text-secondary teks-rata reveal" style="line-height:1.9; --delay:.2s">
                        Program Studi Ilmu Kelautan Universitas Tadulako merupakan salah satu program studi di bawah naungan
                        Fakultas Peternakan dan Perikanan yang resmi berdiri pada 8 Juli 2024. Pembentukan program studi ini
                        dilatarbelakangi oleh potensi sumber daya pesisir dan laut Provinsi Sulawesi Tengah yang sangat
                        besar, serta kebutuhan akan sumber daya manusia yang kompeten dalam bidang ilmu kelautan. Secara
                        geografis, Sulawesi Tengah memiliki wilayah perairan strategis, seperti Selat Makassar, Laut
                        Sulawesi, Teluk Tomini, dan Teluk Tolo, yang menyimpan potensi ekosistem dan sumber daya kelautan
                        yang beragam.
                    </p>
                    <p class="text-secondary teks-rata reveal" style="line-height:1.9; --delay:.3s">
                        Kehadiran Program Studi Ilmu Kelautan merupakan upaya Universitas Tadulako dalam mengembangkan
                        pendidikan, penelitian, dan pengabdian kepada masyarakat di bidang kelautan, sekaligus menjawab
                        berbagai tantangan pengelolaan wilayah pesisir dan laut, seperti pencemaran, degradasi ekosistem,
                        perubahan iklim, serta konservasi sumber daya laut. Program studi ini diarahkan untuk menghasilkan
                        lulusan yang memiliki kompetensi dalam eksplorasi, konservasi, dan mitigasi lingkungan laut secara
                        berkelanjutan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== VISI (pita gelap) ===== -->
    <section class="visi-band section position-relative overflow-hidden text-white">
        <i class="bi bi-compass visi-watermark" aria-hidden="true"></i>
        <div class="container position-relative">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <span class="label-hero reveal"><i class="bi bi-eye-fill me-1" aria-hidden="true"></i>Visi</span>
                    <i class="bi bi-quote visi-kutip d-block mt-3 reveal" style="--delay:.1s" aria-hidden="true"></i>
                    <p class="visi-teks reveal reveal-fokus mb-0" style="--delay:.2s">
                        Menjadi Pusat Pendidikan dan Pengembangan Ilmu Kelautan Bereputasi Internasional yang
                        Berorientasi pada <span class="sorot">Eksplorasi, Konservasi dan Mitigasi</span>
                        Lingkungan Laut Berkelanjutan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== MISI ===== -->
    <section class="section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="mb-4 reveal">
                        <span class="label-bagian"><i class="bi bi-flag-fill me-1" aria-hidden="true"></i>Misi</span>
                        <h2 class="section-title h3 fw-semibold text-navy mt-2">Langkah Kami Mewujudkan Visi</h2>
                    </div>

                    <ol class="misi-daftar list-unstyled mb-0">
                        @foreach ($misi as $m)
                            <li class="misi-item reveal reveal-kiri" style="--delay: {{ $loop->index * 0.15 }}s">
                                <span class="misi-no">{{ $loop->iteration }}</span>
                                <p class="mb-0 teks-rata">{{ $m }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== AKREDITASI ===== -->
    <section class="section pt-0">
        <div class="container">
            <div class="mb-4 reveal">
                <h2 class="section-title h2 fw-semibold text-navy">
                    Akreditasi <span class="teks-merah">Program Studi</span>
                </h2>
            </div>

            @if ($utama)
                <div class="card border-0 shadow-sm kartu-aksen mb-4 reveal">
                    <div class="card-body p-4 p-lg-5">
                        <div class="row g-4 align-items-center">
                            <div class="col-lg-8">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <span class="ikon-bulat ikon-besar ikon-emas"><i class="bi bi-patch-check-fill"
                                            aria-hidden="true"></i></span>
                                    <div>
                                        <h3 class="h5 fw-bold text-navy mb-1">{{ $utama->judul }}</h3>
                                        @if ($utama->peringkat)
                                            <span class="akreditasi-lencana akreditasi-nilai">{{ $utama->peringkat }}</span>
                                        @endif
                                    </div>
                                </div>
                                <dl class="row mb-0 small">
                                    <dt class="col-sm-4 text-secondary fw-semibold">Lembaga</dt>
                                    <dd class="col-sm-8">{{ $utama->lembaga }}</dd>
                                    @if ($utama->nomor_sk)
                                        <dt class="col-sm-4 text-secondary fw-semibold">Nomor SK</dt>
                                        <dd class="col-sm-8" translate="no">{{ $utama->nomor_sk }}</dd>
                                    @endif
                                    <dt class="col-sm-4 text-secondary fw-semibold">Tanggal terbit</dt>
                                    <dd class="col-sm-8">{{ $utama->tanggal->translatedFormat('d F Y') }}</dd>
                                    @if ($utama->masa_berlaku)
                                        <dt class="col-sm-4 text-secondary fw-semibold">Masa berlaku</dt>
                                        <dd class="col-sm-8 mb-0">{{ $utama->masa_berlaku }}</dd>
                                    @endif
                                </dl>
                            </div>

                            <div class="col-lg-4">
                                <div class="d-grid gap-2">
                                    <button type="button" class="btn btn-primary fw-semibold btn-sk"
                                        data-pdf="{{ asset('storage/' . $utama->file) }}"
                                        data-judul="{{ $utama->judul }}">
                                        <i class="bi bi-eye me-1" aria-hidden="true"></i>Lihat SK
                                    </button>
                                    <a href="{{ asset('storage/' . $utama->file) }}" download
                                        class="btn btn-outline-primary fw-semibold">
                                        <i class="bi bi-download me-1" aria-hidden="true"></i>Unduh PDF
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($riwayat->isNotEmpty())
                    <h3 class="riwayat-judul mb-3 reveal"><span class="teks-merah">//</span> Riwayat Akreditasi Prodi</h3>
                    <div class="list-group shadow-sm reveal">
                        @foreach ($riwayat as $r)
                            <div
                                class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                                <div>
                                    <div class="fw-semibold text-navy">{{ $r->judul }}</div>
                                    <div class="small text-muted">{{ $r->tanggal->translatedFormat('d F Y') }}</div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary btn-sk"
                                        data-pdf="{{ asset('storage/' . $r->file) }}"
                                        data-judul="{{ $r->judul }}">Lihat</button>
                                    <a href="{{ asset('storage/' . $r->file) }}" download
                                        class="btn btn-sm btn-outline-secondary">Unduh</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="text-center py-5 text-muted">Data akreditasi belum tersedia.</div>
            @endif
        </div>
    </section>

    <!-- Jendela pratinjau PDF -->
    <div class="modal fade" id="modalSk" tabindex="-1" aria-labelledby="judulSk" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0">
                <div class="modal-header">
                    <h2 class="modal-title h6" id="judulSk"></h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-0">
                    <iframe id="bingkaiSk" title="Pratinjau SK akreditasi" class="w-100 border-0"
                        style="height:75vh"></iframe>
                </div>
                <div class="modal-footer justify-content-between">
                    <a id="tabBaruSk" href="#" target="_blank" rel="noopener"
                        class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i>Buka di tab baru
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const el = document.getElementById('modalSk');
            const modal = new bootstrap.Modal(el);
            const bingkai = document.getElementById('bingkaiSk');

            document.querySelectorAll('.btn-sk').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    bingkai.src = btn.dataset.pdf;
                    document.getElementById('tabBaruSk').href = btn.dataset.pdf;
                    document.getElementById('judulSk').textContent = btn.dataset.judul;
                    modal.show();
                });
            });
            el.addEventListener('hidden.bs.modal', function() {
                bingkai.src = 'about:blank';
            });
        });
    </script>
@endpush
