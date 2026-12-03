@extends('layouts.app')

@section('title', 'Tambah Alternatif')

@section('content')
    <div class="page-head">
        <div>
            <h1>Tambah Alternatif</h1>
            <p class="sub">Tambahkan fitur SIAT baru yang akan dinilai prioritas perbaikannya.</p>
        </div>
    </div>
    <div class="card">
        <form class="narrow" method="POST" action="{{ route('alternatives.store') }}">
            @csrf
            @include('alternatives._form')
            <div class="form-actions">
                <button class="btn" type="submit">Simpan</button>
                <a class="btn btn-ghost" href="{{ route('alternatives.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
