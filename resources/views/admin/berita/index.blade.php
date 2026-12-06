@extends('layouts.admin')

@section('title', 'Kelola Berita')
@section('judul_halaman', 'Berita & Kegiatan')
@section('subjudul', 'Daftar artikel, pengumuman, dan kegiatan program studi')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            {{-- Pencarian, filter, dan tombol tambah --}}
            <div class="row g-2 align-items-center">
                <div class="col-12 col-lg">
                    <form method="GET" class="row g-2">
                        <div class="col-12 col-sm">
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-search" aria-hidden="true"></i></span>
                                <input type="search" name="q" value="{{ request('q') }}" class="form-control"
                                    placeholder="Cari judul berita..." aria-label="Cari judul">
                            </div>
                        </div>
                        <div class="col-8 col-sm-4 col-md-3">
                            <select name="kategori" class="form-select" aria-label="Filter kategori">
                                <option value="">Semua kategori</option>
                                @foreach ($daftarKategori as $kat)
                                    <option value="{{ $kat }}" @selected(request('kategori') === $kat)>{{ $kat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-4 col-sm-auto d-flex gap-2">
                            <button class="btn btn-primary" type="submit">Cari</button>
                            @if (request()->hasAny(['q', 'kategori']))
                                <a href="{{ route('admin.berita.index') }}" class="btn btn-light border"
                                    aria-label="Reset"><i class="bi bi-x-lg"></i></a>
                            @endif
                        </div>
                    </form>
                </div>
                <div class="col-12 col-lg-auto">
                    <a href="{{ route('admin.berita.create') }}" class="btn btn-ocean fw-semibold w-100">
                        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Berita
                    </a>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tabel-admin">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width:60px">No</th>
                        <th>Berita</th>
                        <th class="d-none d-md-table-cell">Kategori</th>
                        <th class="d-none d-lg-table-cell">Tanggal</th>
                        <th class="text-end pe-4" style="width:140px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($beritas as $index => $berita)
                        <tr>
                            <td class="ps-4 text-muted">{{ $beritas->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if ($berita->gambar)
                                        <img src="{{ asset('storage/' . $berita->gambar) }}" alt=""
                                            class="thumb-admin" loading="lazy">
                                    @else
                                        <span class="thumb-admin thumb-kosong"><i class="bi bi-image"
                                                aria-hidden="true"></i></span>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="fw-semibold text-navy">{{ $berita->juduls }}</div>
                                        <div class="small text-muted d-md-none">{{ $berita->kategori }} &middot;
                                            {{ $berita->created_at->translatedFormat('d M Y') }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="d-none d-md-table-cell">
                                <span
                                    class="badge badge-kat badge-kat-{{ Str::slug($berita->kategori) }}">{{ $berita->kategori }}</span>
                            </td>
                            <td class="d-none d-lg-table-cell text-muted small">
                                {{ $berita->created_at->translatedFormat('d M Y') }}</td>
                            <td class="text-end pe-4 text-nowrap">
                                <a href="{{ route('admin.berita.edit', $berita) }}" class="btn btn-sm btn-outline-primary"
                                    aria-label="Edit {{ $berita->juduls }}">
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                </a>
                                <form action="{{ route('admin.berita.destroy', $berita) }}" method="POST"
                                    class="d-inline form-hapus" data-nama="{{ $berita->juduls }}">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                        aria-label="Hapus {{ $berita->juduls }}">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2" aria-hidden="true"></i>
                                {{ request()->hasAny(['q', 'kategori']) ? 'Tidak ada berita yang cocok.' : 'Belum ada data berita.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($beritas->hasPages())
            <div
                class="card-footer bg-white d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <small class="text-muted">Menampilkan {{ $beritas->firstItem() }}-{{ $beritas->lastItem() }} dari
                    {{ $beritas->total() }} berita</small>
                {{ $beritas->links() }}
            </div>
        @endif
    </div>
@endsection
