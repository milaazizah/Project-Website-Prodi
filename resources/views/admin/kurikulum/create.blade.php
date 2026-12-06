@extends('layouts.admin')

@section('title', 'Tambah Mata Kuliah')
@section('judul_halaman', 'Tambah Mata Kuliah')
@section('subjudul', 'Masukkan mata kuliah ke kurikulum')

@section('content')
    <div class="row">
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.kurikulum.store') }}" method="POST">
                        @csrf
                        @include('admin.kurikulum._form', ['tombol' => 'Simpan Mata Kuliah'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
