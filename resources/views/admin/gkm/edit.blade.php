@extends('layouts.admin')

@section('title', 'Edit Anggota GKM')
@section('judul_halaman', 'Edit Anggota GKM')
@section('subjudul', $anggota->nama)

@section('content')
    <div class="row">
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.gkm.update', $anggota) }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        @include('admin.gkm._form', ['tombol' => 'Perbarui Anggota'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
