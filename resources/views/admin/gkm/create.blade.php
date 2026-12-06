@extends('layouts.admin')

@section('title', 'Tambah Anggota GKM')
@section('judul_halaman', 'Tambah Anggota GKM')

@section('content')
    <div class="row">
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.gkm.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @include('admin.gkm._form', ['tombol' => 'Simpan Anggota'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
