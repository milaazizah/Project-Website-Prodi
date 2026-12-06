@extends('layouts.admin')

@section('title', 'Dokumen Mutu')
@section('judul_halaman', 'Dokumen Mutu')
@section('subjudul', 'Kebijakan, standar, SOP, dan laporan penjaminan mutu')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-lg">
                    <form method="GET" class="d-flex gap-2">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-search" aria-hidden="true"></i></span>
                            <input type="search" name="q" value="{{ request('q') }}" class="form-control"
                                placeholder="Cari judul dokumen..." aria-label="Cari dokumen">
                        </div>
                        <button class="btn btn-primary" type="submit">Cari</button>
                        @if (request()->filled('q'))
                            <a href="{{ route('admin.dokumen-mutu.index') }}" class="btn btn-light border"
                                aria-label="Reset"><i class="bi bi-x-lg"></i></a>
                        @endif
                    </form>
                </div>
                <div class="col-12 col-lg-auto">
                    <a href="{{ route('admin.dokumen-mutu.create') }}" class="btn btn-ocean fw-semibold w-100">
                        <i class="bi bi-upload me-1" aria-hidden="true"></i>Unggah Dokumen
                    </a>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tabel-admin">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Dokumen</th>
                        <th class="d-none d-md-table-cell">Kategori</th>
                        <th class="d-none d-lg-table-cell">Tahun</th>
                        <th class="text-end pe-4" style="width:140px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftar as $d)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="thumb-admin thumb-kosong"><i class="bi bi-file-earmark-pdf"
                                            aria-hidden="true"></i></span>
                                    <div class="min-w-0">
                                        <div class="fw-semibold text-navy">{{ $d->judul }}</div>
                                        <div class="small text-muted">{{ $d->ukuran }} <span class="d-md-none">&middot;
                                                {{ $d->kategori }}</span></div>
                                    </div>
                                </div>
                            </td>
                            <td class="d-none d-md-table-cell"><span
                                    class="badge badge-kat badge-kat-penelitian">{{ $d->kategori }}</span></td>
                            <td class="d-none d-lg-table-cell text-muted">{{ $d->tahun ?: '-' }}</td>
                            <td class="text-end pe-4 text-nowrap">
                                <a href="{{ route('admin.dokumen-mutu.edit', $d) }}" class="btn btn-sm btn-outline-primary"
                                    aria-label="Edit {{ $d->judul }}">
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                </a>
                                <form action="{{ route('admin.dokumen-mutu.destroy', $d) }}" method="POST"
                                    class="d-inline form-hapus" data-nama="{{ $d->judul }}">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                        aria-label="Hapus {{ $d->judul }}">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                {{ request()->filled('q') ? 'Tidak ada dokumen yang cocok.' : 'Belum ada dokumen mutu.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($daftar->hasPages())
            <div class="card-footer bg-white d-flex justify-content-center">{{ $daftar->links() }}</div>
        @endif
    </div>
@endsection
