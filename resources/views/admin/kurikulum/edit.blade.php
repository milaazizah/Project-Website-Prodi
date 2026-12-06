@extends('layouts.admin')

@section('title', 'Edit Mata Kuliah')
@section('judul_halaman', 'Edit Mata Kuliah')
@section('subjudul', $kurikulum->nama)

@section('content')
    <div class="row">
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.kurikulum.update', $kurikulum) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('admin.kurikulum._form', ['tombol' => 'Perbarui Mata Kuliah'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
