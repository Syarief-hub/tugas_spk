@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <h1>Penentuan Prioritas Perbaikan Fitur SIAT</h1>
    <p>
        Aplikasi ini membantu menentukan urutan prioritas perbaikan fitur
        Sistem Informasi Akademik Terpadu (SIAT) menggunakan metode TOPSIS.
        Perhitungan dilakukan oleh script Python dan ditampilkan langkah demi langkah.
    </p>

    <div class="card">
        <h2 style="margin-top:0">Ringkasan Data</h2>
        <ul>
            <li>Jumlah kriteria: <strong>{{ $criteriaCount }}</strong> (total bobot: <strong>{{ rtrim(rtrim(number_format($totalWeight, 2, ',', '.'), '0'), ',') }}</strong> dari 100)</li>
            <li>Jumlah alternatif (fitur SIAT): <strong>{{ $alternativesCount }}</strong></li>
            <li>Jumlah nilai yang sudah diisi: <strong>{{ $scoresCount }}</strong></li>
        </ul>
    </div>

    <div class="card">
        <h2 style="margin-top:0">Langkah Penggunaan</h2>
        <ol>
            <li>Isi <a href="{{ route('criteria.index') }}">Kriteria</a> beserta bobot dan atribut benefit/cost (total bobot harus 100).</li>
            <li>Isi <a href="{{ route('alternatives.index') }}">Alternatif</a>, yaitu fitur-fitur SIAT yang dinilai.</li>
            <li>Isi <a href="{{ route('scores.index') }}">Matriks Keputusan</a> dengan nilai setiap alternatif untuk setiap kriteria.</li>
            <li>Buka <a href="{{ route('topsis.index') }}">Hasil TOPSIS</a> untuk melihat peringkat prioritas perbaikan.</li>
        </ol>
    </div>
@endsection
