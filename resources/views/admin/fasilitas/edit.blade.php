@extends('layouts.admin')

@section('title', 'Edit Fasilitas')
@section('judul_halaman', 'Edit Fasilitas')
@section('subjudul', $fasilitas->nama)

@section('content')
    <div class="row">
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.fasilitas.update', $fasilitas) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf @method('PUT')
                        @include('admin.fasilitas._form', ['tombol' => 'Perbarui Fasilitas'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
