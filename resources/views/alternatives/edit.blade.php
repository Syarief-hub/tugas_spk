@extends('layouts.app')

@section('title', 'Ubah Alternatif')

@section('content')
    <h1>Ubah Alternatif</h1>
    <form method="POST" action="{{ route('alternatives.update', $alternative) }}">
        @csrf @method('PUT')
        @include('alternatives._form')
        <p><button class="btn" type="submit">Simpan Perubahan</button>
           <a href="{{ route('alternatives.index') }}">Batal</a></p>
    </form>
@endsection
