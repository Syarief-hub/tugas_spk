@extends('layouts.app')

@section('title', 'Tambah Alternatif')

@section('content')
    <h1>Tambah Alternatif</h1>
    <form method="POST" action="{{ route('alternatives.store') }}">
        @csrf
        @include('alternatives._form')
        <p><button class="btn" type="submit">Simpan</button>
           <a href="{{ route('alternatives.index') }}">Batal</a></p>
    </form>
@endsection
