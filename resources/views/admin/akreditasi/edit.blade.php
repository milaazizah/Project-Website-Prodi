@extends('layouts.admin')

@section('title', 'Edit SK Akreditasi')
@section('judul_halaman', 'Edit SK Akreditasi')
@section('subjudul', $akreditasi->judul)

@section('content')
    <div class="row">
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.akreditasi.update', $akreditasi) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf @method('PUT')
                        @include('admin.akreditasi._form', ['tombol' => 'Perbarui SK'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
