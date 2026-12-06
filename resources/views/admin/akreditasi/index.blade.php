@extends('layouts.admin')

@section('title', 'Kelola Akreditasi')
@section('judul_halaman', 'Akreditasi')
@section('subjudul', 'SK akreditasi program studi')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body d-flex justify-content-end">
            <a href="{{ route('admin.akreditasi.create') }}" class="btn btn-primary fw-semibold">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah SK
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">SK</th>
                        <th class="d-none d-md-table-cell">Tanggal</th>
                        <th class="text-end pe-4" style="width:160px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($akreditasis as $a)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-semibold">{{ $a->judul }}</div>
                                <div class="small text-muted">
                                    {{ $a->lembaga }}{{ $a->peringkat ? ' · ' . $a->peringkat : '' }}</div>
                                @if ($a->is_aktif)
                                    <span class="badge text-bg-warning mt-1">SK utama</span>
                                @endif
                            </td>
                            <td class="d-none d-md-table-cell text-muted small">{{ $a->tanggal->translatedFormat('d M Y') }}
                            </td>
                            <td class="text-end pe-4 text-nowrap">
                                <a href="{{ asset('storage/' . $a->file) }}" target="_blank" rel="noopener"
                                    class="btn btn-sm btn-outline-secondary" aria-label="Lihat PDF">
                                    <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i>
                                </a>
                                <a href="{{ route('admin.akreditasi.edit', $a) }}" class="btn btn-sm btn-outline-primary"
                                    aria-label="Edit">
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                </a>
                                <form action="{{ route('admin.akreditasi.destroy', $a) }}" method="POST"
                                    class="d-inline form-hapus" data-nama="{{ $a->judul }}">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-5 text-muted">Belum ada SK akreditasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
