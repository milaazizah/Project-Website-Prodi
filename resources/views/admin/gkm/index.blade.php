@extends('layouts.admin')

@section('title', 'Kelola Anggota GKM')
@section('judul_halaman', 'Anggota GKM')
@section('subjudul', 'Anggota yang tergabung dalam Gugus Kendali Mutu')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-lg">
                    <form method="GET" class="d-flex gap-2">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-search" aria-hidden="true"></i></span>
                            <input type="search" name="q" value="{{ request('q') }}" class="form-control"
                                placeholder="Cari nama anggota..." aria-label="Cari anggota">
                        </div>
                        <button class="btn btn-primary" type="submit">Cari</button>
                        @if (request()->filled('q'))
                            <a href="{{ route('admin.gkm.index') }}" class="btn btn-light border" aria-label="Reset"><i
                                    class="bi bi-x-lg"></i></a>
                        @endif
                    </form>
                </div>
                <div class="col-12 col-lg-auto">
                    <a href="{{ route('admin.gkm.create') }}" class="btn btn-ocean fw-semibold w-100">
                        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Anggota
                    </a>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tabel-admin">
                <thead class="table-light">
                    <tr>
                        <th>Anggota</th>
                        <th class="d-none d-md-table-cell">Jabatan</th>
                        <th class="d-none d-lg-table-cell">Bidang Keahlian / Keterangan</th>
                        <th class="text-end pe-4" style="width:140px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftar as $a)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $a->foto_url }}" alt="{{ $a->nama_tampil }}" class="avatar-admin"
                                        loading="lazy">
                                    <div class="min-w-0">
                                        <div class="fw-semibold text-navy">
                                            {{ $a->nama_tampil }}
                                            @if (!$a->dosen_id)
                                                <span class="badge bg-secondary-subtle text-secondary border ms-1"
                                                    style="font-size: 0.7rem;">Manual</span>
                                            @endif
                                        </div>
                                        <div class="small text-muted d-md-none">{{ $a->jabatan }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="d-none d-md-table-cell">
                                <span
                                    class="badge badge-kat {{ $a->jabatan === 'Anggota' ? 'badge-kat-penelitian' : 'badge-kat-akademik' }}">{{ $a->jabatan }}</span>
                            </td>
                            <td class="d-none d-lg-table-cell text-muted small">{{ $a->keterangan_tampil ?? '-' }}</td>
                            <td class="text-end pe-4 text-nowrap">
                                <a href="{{ route('admin.gkm.edit', $a) }}" class="btn btn-sm btn-outline-primary"
                                    aria-label="Edit {{ $a->nama_tampil }}">
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                </a>
                                <form action="{{ route('admin.gkm.destroy', $a) }}" method="POST"
                                    class="d-inline form-hapus" data-nama="{{ $a->nama_tampil }}">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                        aria-label="Keluarkan {{ $a->nama_tampil }}">
                                        <i class="bi bi-person-dash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                {{ request()->filled('q') ? 'Tidak ada anggota yang cocok.' : 'Belum ada anggota GKM.' }}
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
