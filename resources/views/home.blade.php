@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @php
        $fmtNum = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
        $expectedScores = $criteriaCount * $alternativesCount;
        $completePct = $expectedScores > 0 ? round($scoresCount / $expectedScores * 100) : 0;
    @endphp

    <div class="page-head">
        <div>
            <h1>Penentuan Prioritas Perbaikan Fitur SIAT</h1>
            <p class="sub">
                Aplikasi ini membantu menentukan urutan prioritas perbaikan fitur Sistem Informasi
                Akademik Terpadu (SIAT) menggunakan metode TOPSIS. Perhitungan dilakukan oleh
                script Python dan ditampilkan langkah demi langkah.
            </p>
        </div>
        <div class="actions">
            <a class="btn" href="{{ route('topsis.index') }}">Lihat Hasil TOPSIS</a>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="label">Kriteria</div>
            <div class="value">{{ $criteriaCount }}</div>
            <div class="hint">kriteria penilaian dari kuesioner</div>
        </div>
        <div class="stat">
            <div class="label">Total Bobot</div>
            <div class="value">{{ $fmtNum($totalWeight) }}<span style="font-size:1rem; color:var(--muted)"> / 100</span></div>
            <div class="hint">
                @if ((float) $totalWeight === 100.0)
                    <span class="badge badge-ok">Siap dihitung</span>
                @else
                    <span class="badge badge-warn">Harus tepat 100</span>
                @endif
            </div>
        </div>
        <div class="stat">
            <div class="label">Alternatif</div>
            <div class="value">{{ $alternativesCount }}</div>
            <div class="hint">fitur SIAT yang dinilai</div>
        </div>
        <div class="stat">
            <div class="label">Nilai Terisi</div>
            <div class="value">{{ $scoresCount }}<span style="font-size:1rem; color:var(--muted)"> / {{ $expectedScores }}</span></div>
            <div class="hint">
                @if ($expectedScores > 0 && $scoresCount >= $expectedScores)
                    <span class="badge badge-ok">Matriks lengkap ({{ $completePct }}%)</span>
                @else
                    <span class="badge badge-warn">Matriks terisi {{ $completePct }}%</span>
                @endif
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Langkah Penggunaan</h2>
        <ol class="steps">
            <li><span>Isi <a href="{{ route('criteria.index') }}">Kriteria</a> beserta bobot dan atribut benefit/cost. Total bobot harus tepat 100.</span></li>
            <li><span>Isi <a href="{{ route('alternatives.index') }}">Alternatif</a>, yaitu fitur-fitur SIAT yang akan dinilai.</span></li>
            <li><span>Isi <a href="{{ route('scores.index') }}">Matriks Keputusan</a> dengan nilai setiap alternatif untuk setiap kriteria.</span></li>
            <li><span>Buka <a href="{{ route('topsis.index') }}">Hasil TOPSIS</a> untuk melihat peringkat prioritas perbaikan.</span></li>
        </ol>
    </div>
@endsection
