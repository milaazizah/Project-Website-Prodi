@extends('layouts.admin')

@section('title', 'Edit Dokumen Mutu')
@section('judul_halaman', 'Edit Dokumen Mutu')
@section('subjudul', $dokumen->judul)

@section('content')
    <div class="row">
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.dokumen-mutu.update', $dokumen) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf @method('PUT')
                        @include('admin.dokumen-mutu._form', ['tombol' => 'Perbarui Dokumen'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
