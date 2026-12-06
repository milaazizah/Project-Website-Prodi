@extends('layouts.admin')

@section('title', 'Kelola Kurikulum')
@section('judul_halaman', 'Kurikulum')
@section('subjudul', 'Mata kuliah per semester')

@section('content')

    {{-- Ringkasan per semester: klik untuk memfilter --}}
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('admin.kurikulum.index') }}" class="sem-chip {{ $semester ? '' : 'aktif' }}">
            <strong>Semua</strong>
            <small>{{ $ringkasan->sum('jumlah') }} mk &middot; {{ $ringkasan->sum('total') }} SKS</small>
        </a>
        @foreach ($ringkasan as $r)
            <a href="{{ route('admin.kurikulum.index', ['semester' => $r->semester]) }}"
                class="sem-chip {{ $semester === (int) $r->semester ? 'aktif' : '' }}">
                <strong>Sem {{ $r->semester }}</strong>
                <small>{{ $r->jumlah }} mk &middot; {{ $r->total }} SKS</small>
            </a>
        @endforeach
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-lg">
                    <form method="GET" class="d-flex gap-2">
                        @if ($semester)
                            <input type="hidden" name="semester" value="{{ $semester }}">
                        @endif
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-search" aria-hidden="true"></i></span>
                            <input type="search" name="q" value="{{ request('q') }}" class="form-control"
                                placeholder="Cari nama atau kode mata kuliah..." aria-label="Cari mata kuliah">
                        </div>
                        <button class="btn btn-primary" type="submit">Cari</button>
                        @if (request()->filled('q') || $semester)
                            <a href="{{ route('admin.kurikulum.index') }}" class="btn btn-light border"
                                aria-label="Reset"><i class="bi bi-x-lg"></i></a>
                        @endif
                    </form>
                </div>
                <div class="col-12 col-lg-auto">
                    <a href="{{ route('admin.kurikulum.create', $semester ? ['semester' => $semester] : []) }}"
                        class="btn btn-ocean fw-semibold w-100">
                        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Mata Kuliah
                    </a>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tabel-admin">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width:90px">Sem.</th>
                        <th>Mata Kuliah</th>
                        <th class="d-none d-md-table-cell">Kode</th>
                        <th class="text-center" style="width:80px">SKS</th>
                        <th class="text-end pe-4" style="width:140px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($matkuls as $mk)
                        <tr>
                            <td class="ps-4"><span class="badge-semester">{{ $mk->semester }}</span></td>
                            <td>
                                <div class="fw-semibold text-navy">{{ $mk->nama }}</div>
                                <div class="small text-muted d-md-none">{{ $mk->kode }}</div>
                            </td>
                            <td class="d-none d-md-table-cell text-muted">{{ $mk->kode }}</td>
                            <td class="text-center"><span class="badge-sks">{{ $mk->sks }}</span></td>
                            <td class="text-end pe-4 text-nowrap">
                                <a href="{{ route('admin.kurikulum.edit', $mk) }}" class="btn btn-sm btn-outline-primary"
                                    aria-label="Edit {{ $mk->nama }}">
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                </a>

                                <form action="{{ route('admin.kurikulum.destroy', $mk) }}" method="POST"
                                    class="d-inline form-hapus" data-nama="{{ $mk->nama }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-journal-bookmark fs-1 d-block mb-2" aria-hidden="true"></i>
                                {{ request()->filled('q') || $semester ? 'Tidak ada mata kuliah yang cocok.' : 'Belum ada data kurikulum.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($matkuls->hasPages())
            <div
                class="card-footer bg-white d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <small class="text-muted">Menampilkan {{ $matkuls->firstItem() }}-{{ $matkuls->lastItem() }} dari
                    {{ $matkuls->total() }} mata kuliah</small>
                {{ $matkuls->links() }}
            </div>
        @endif
    </div>
@endsection
