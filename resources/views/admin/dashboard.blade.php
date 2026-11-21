@extends('layouts.admin')

@section('title', 'Dashboard')
@section('judul_halaman', 'Dashboard')

@section('content')
@php
    $kartu = [
        ['label' => 'Total Berita',   'nilai' => $total,                         'ikon' => 'bi-newspaper',      'warna' => ''],
        ['label' => 'Penelitian',     'nilai' => $perKat['Penelitian'] ?? 0,     'ikon' => 'bi-flask',          'warna' => ''],
        ['label' => 'Akademik',       'nilai' => $perKat['Akademik'] ?? 0,       'ikon' => 'bi-mortarboard',    'warna' => 'ikon-merah'],
        ['label' => 'Kemahasiswaan',  'nilai' => $perKat['Kemahasiswaan'] ?? 0,  'ikon' => 'bi-people',         'warna' => 'ikon-emas'],
    ];
@endphp

<div class="row g-3 g-lg-4 mb-4">
    @foreach($kartu as $k)
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 kartu-aksen card-hover">
            <div class="card-body d-flex align-items-center gap-3 p-3 p-lg-4">
                <span class="ikon-bulat ikon-besar {{ $k['warna'] }}"><i class="bi {{ $k['ikon'] }}" aria-hidden="true"></i></span>
                <div>
                    <div class="stat-angka">{{ $k['nilai'] }}</div>
                    <div class="small text-muted">{{ $k['label'] }}</div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h2 class="h6 fw-semibold text-navy mb-0">Berita Terbaru</h2>
        <a href="{{ route('admin.berita.create') }}" class="btn btn-sm btn-ocean">
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah
        </a>
    </div>
    <ul class="list-group list-group-flush">
        @forelse($terbaru as $b)
            <li class="list-group-item d-flex justify-content-between align-items-center gap-3 py-3">
                <div class="text-truncate">
                    <a href="{{ route('admin.berita.edit', $b) }}" class="fw-semibold text-navy text-decoration-none">{{ $b->juduls }}</a>
                    <div class="small text-muted">{{ $b->created_at->translatedFormat('d M Y') }}</div>
                </div>
                <span class="badge badge-kat badge-kat-{{ Str::slug($b->kategori) }}">{{ $b->kategori }}</span>
            </li>
        @empty
            <li class="list-group-item text-center text-muted py-5">Belum ada berita.</li>
        @endforelse
    </ul>
</div>
@endsection