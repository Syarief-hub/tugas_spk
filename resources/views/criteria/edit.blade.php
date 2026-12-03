@extends('layouts.app')

@section('title', 'Ubah Kriteria')

@section('content')
    <div class="page-head">
        <div>
            <h1>Ubah Kriteria</h1>
            <p class="sub">Perbarui nama, bobot, atribut, atau pedoman skor kriteria ini.</p>
        </div>
    </div>
    <div class="card">
        <form class="narrow" method="POST" action="{{ route('criteria.update', $criterion) }}">
            @csrf @method('PUT')
            @include('criteria._form')
            <div class="form-actions">
                <button class="btn" type="submit">Simpan Perubahan</button>
                <a class="btn btn-ghost" href="{{ route('criteria.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
