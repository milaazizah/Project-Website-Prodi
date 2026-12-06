@extends('layouts.admin')

@section('title', 'Kelola Dosen')
@section('judul_halaman', 'Dosen & Peneliti')
@section('subjudul', 'Data tenaga pengajar program studi')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-lg">
                    <form method="GET" class="d-flex gap-2">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-search" aria-hidden="true"></i></span>
                            <input type="search" name="q" value="{{ request('q') }}" class="form-control"
                                placeholder="Cari nama atau bidang keahlian..." aria-label="Cari dosen">
                        </div>
                        <button class="btn btn-primary" type="submit">Cari</button>
                        @if (request()->filled('q'))
                            <a href="{{ route('admin.dosen.index') }}" class="btn btn-light border" aria-label="Reset"><i
                                    class="bi bi-x-lg"></i></a>
                        @endif
                    </form>
                </div>
                <div class="col-12 col-lg-auto">
                    <a href="{{ route('admin.dosen.create') }}" class="btn btn-ocean fw-semibold w-100">
                        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Dosen
                    </a>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tabel-admin">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width:60px">No</th>
                        <th>Dosen</th>
                        <th class="d-none d-md-table-cell">Bidang Keahlian</th>
                        <th class="text-end pe-4" style="width:140px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dosens as $index => $dosen)
                        <tr>
                            <td class="ps-4 text-muted">{{ $dosens->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $dosen->foto_url }}" alt="" class="avatar-admin" loading="lazy">
                                    <div class="min-w-0">
                                        <div class="fw-semibold text-navy">{{ $dosen->nama }}</div>
                                        <div class="small text-muted d-md-none">{{ $dosen->bidang_keahlian }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="d-none d-md-table-cell">
                                <span class="badge badge-kat badge-kat-penelitian">{{ $dosen->bidang_keahlian }}</span>
                            </td>

                            <td class="text-end pe-4 text-nowrap">
                                <a href="{{ route('admin.dosen.edit', $dosen) }}" class="btn btn-sm btn-outline-primary"
                                    aria-label="Edit {{ $dosen->nama }}">
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                </a>
                                <form action="{{ route('admin.dosen.destroy', $dosen) }}" method="POST"
                                    class="d-inline form-hapus" data-nama="{{ $dosen->nama }}">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                        aria-label="Hapus {{ $dosen->nama }}">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-people fs-1 d-block mb-2" aria-hidden="true"></i>
                                {{ request()->filled('q') ? 'Tidak ada dosen yang cocok.' : 'Belum ada data dosen.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($dosens->hasPages())
            <div
                class="card-footer bg-white d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <small class="text-muted">Menampilkan {{ $dosens->firstItem() }}-{{ $dosens->lastItem() }} dari
                    {{ $dosens->total() }} dosen</small>
                {{ $dosens->links() }}
            </div>
        @endif
    </div>
@endsection
