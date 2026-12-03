@extends('layouts.app')

@section('title', 'Tambah Kriteria')

@section('content')
    <h1>Tambah Kriteria</h1>
    <form method="POST" action="{{ route('criteria.store') }}">
        @csrf
        @include('criteria._form')
        <p><button class="btn" type="submit">Simpan</button>
           <a href="{{ route('criteria.index') }}">Batal</a></p>
    </form>
@endsection
