@extends('layouts.admin')

@section('title', 'Tambah Berita')
@section('judul_halaman', 'Tambah Berita')
@section('subjudul', 'Buat artikel atau kegiatan baru')

@section('content')
    <div class="row">
        <div class="col-xl-9">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @include('admin.berita._form', ['tombol' => 'Simpan Berita'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
