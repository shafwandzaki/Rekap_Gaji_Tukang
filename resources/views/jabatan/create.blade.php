@extends('app')

@section('judul', 'Tambah Jabatan')

@section('isi')

    <h1 class="mb-6 text-2xl font-bold">Jabatan</h1>

    <form method="POST" action="{{ route('jabatan.store') }}">
        @csrf
        @include('jabatan.form')
    </form>

@endsection