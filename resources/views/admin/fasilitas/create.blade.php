@extends('layouts.admin')

@section('title', 'Tambah Fasilitas')
@section('judul_halaman', 'Tambah Fasilitas')

@section('content')
    <div class="row">
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.fasilitas.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @include('admin.fasilitas._form', ['tombol' => 'Simpan Fasilitas'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
