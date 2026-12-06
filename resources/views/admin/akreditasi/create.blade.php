@extends('layouts.admin')

@section('title', 'Tambah SK Akreditasi')
@section('judul_halaman', 'Tambah SK Akreditasi')

@section('content')
    <div class="row">
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.akreditasi.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @include('admin.akreditasi._form', ['tombol' => 'Simpan SK'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
