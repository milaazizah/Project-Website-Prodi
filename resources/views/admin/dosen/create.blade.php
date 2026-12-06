@extends('layouts.admin')

@section('title', 'Tambah Dosen')
@section('judul_halaman', 'Tambah Dosen')
@section('subjudul', 'Daftarkan dosen atau peneliti baru')

@section('content')
    <div class="row">
        <div class="col-xl-9">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.dosen.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @include('admin.dosen._form', ['tombol' => 'Simpan Dosen'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
