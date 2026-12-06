@extends('layouts.admin')

@section('title', 'Edit Berita')
@section('judul_halaman', 'Edit Berita')
@section('subjudul', $berita->juduls)

@section('content')
    <div class="row">
        <div class="col-xl-9">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.berita.update', $berita) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        @include('admin.berita._form', ['tombol' => 'Perbarui Berita'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
