@extends('app')

@section('judul', 'Edit Jabatan')

@section('isi')

    <h1 class="mb-6 text-2xl font-bold">Jabatan</h1>

    <form method="POST" action="{{ route('jabatan.update', $jabatan) }}">
        @csrf
        @method('PUT')
        @include('jabatan.form')
    </form>

@endsection