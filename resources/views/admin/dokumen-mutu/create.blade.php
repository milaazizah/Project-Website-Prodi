@extends('layouts.admin')

@section('title', 'Unggah Dokumen Mutu')
@section('judul_halaman', 'Unggah Dokumen Mutu')

@section('content')
    <div class="row">
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.dokumen-mutu.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @include('admin.dokumen-mutu._form', ['tombol' => 'Unggah Dokumen'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
