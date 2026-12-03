@extends('layouts.app')

@section('title', 'Ubah Alternatif')

@section('content')
    <div class="page-head">
        <div>
            <h1>Ubah Alternatif</h1>
            <p class="sub">Perbarui nama atau keterangan fitur SIAT ini.</p>
        </div>
    </div>
    <div class="card">
        <form class="narrow" method="POST" action="{{ route('alternatives.update', $alternative) }}">
            @csrf @method('PUT')
            @include('alternatives._form')
            <div class="form-actions">
                <button class="btn" type="submit">Simpan Perubahan</button>
                <a class="btn btn-ghost" href="{{ route('alternatives.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
