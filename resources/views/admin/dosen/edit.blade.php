@extends('layouts.admin')

@section('title', 'Edit Dosen')
@section('judul_halaman', 'Edit Dosen')
@section('subjudul', $dosen->nama)

@section('content')
    <div class="row">
        <div class="col-xl-9">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.dosen.update', $dosen) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        @include('admin.dosen._form', ['tombol' => 'Perbarui Dosen'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
