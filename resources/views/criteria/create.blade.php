@extends('layouts.app')

@section('title', 'Tambah Kriteria')

@section('content')
    <div class="page-head">
        <div>
            <h1>Tambah Kriteria</h1>
            <p class="sub">Tambahkan kriteria penilaian baru beserta bobot dan atributnya.</p>
        </div>
    </div>
    <div class="card">
        <form class="narrow" method="POST" action="{{ route('criteria.store') }}">
            @csrf
            @include('criteria._form')
            <div class="form-actions">
                <button class="btn" type="submit">Simpan</button>
                <a class="btn btn-ghost" href="{{ route('criteria.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
