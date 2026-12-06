@extends('layouts.admin')

@section('title', 'Kelola Fasilitas')
@section('judul_halaman', 'Fasilitas')
@section('subjudul', 'Laboratorium, peralatan, dan sarana program studi')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body d-flex justify-content-end">
            <a href="{{ route('admin.fasilitas.create') }}" class="btn btn-ocean fw-semibold">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Fasilitas
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tabel-admin">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Fasilitas</th>
                        <th class="d-none d-md-table-cell">Kategori</th>
                        <th class="text-end pe-4" style="width:140px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftar as $f)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    @if ($f->gambar)
                                        <img src="{{ asset('storage/' . $f->gambar) }}" alt="" class="thumb-admin"
                                            loading="lazy">
                                    @else
                                        <span class="thumb-admin thumb-kosong"><i class="bi bi-building"
                                                aria-hidden="true"></i></span>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="fw-semibold text-navy">{{ $f->nama }}</div>
                                        <div class="small text-muted d-md-none">{{ $f->kategori }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="d-none d-md-table-cell"><span
                                    class="badge badge-kat badge-kat-penelitian">{{ $f->kategori }}</span></td>
                            <td class="text-end pe-4 text-nowrap">
                                <a href="{{ route('admin.fasilitas.edit', $f) }}" class="btn btn-sm btn-outline-primary"
                                    aria-label="Edit {{ $f->nama }}">
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                </a>
                                <form action="{{ route('admin.fasilitas.destroy', $f) }}" method="POST"
                                    class="d-inline form-hapus" data-nama="{{ $f->nama }}">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                        aria-label="Hapus {{ $f->nama }}">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-5 text-muted">Belum ada data fasilitas.</td>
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
