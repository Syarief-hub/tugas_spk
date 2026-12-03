@extends('layouts.app')

@section('title', 'Ubah Kriteria')

@section('content')
    <h1>Ubah Kriteria</h1>
    <form method="POST" action="{{ route('criteria.update', $criterion) }}">
        @csrf @method('PUT')
        @include('criteria._form')
        <p><button class="btn" type="submit">Simpan Perubahan</button>
           <a href="{{ route('criteria.index') }}">Batal</a></p>
    </form>
@endsection
