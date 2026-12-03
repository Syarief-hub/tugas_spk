@extends('layouts.app')

@section('title', 'Matriks Keputusan')

@section('content')
    <h1>Matriks Keputusan</h1>

    @if ($criteria->isEmpty() || $alternatives->isEmpty())
        <p class="muted">Isi <a href="{{ route('criteria.index') }}">kriteria</a> dan
           <a href="{{ route('alternatives.index') }}">alternatif</a> terlebih dahulu.</p>
    @else
        <p class="muted">Isi nilai setiap alternatif (baris) untuk setiap kriteria (kolom), lalu simpan.</p>
        <form method="POST" action="{{ route('scores.store') }}">
            @csrf
            <table>
                <thead>
                    <tr>
                        <th>Alternatif</th>
                        @foreach ($criteria as $criterion)
                            <th class="num">{{ $criterion->code }}<br>
                                <small class="muted">{{ $criterion->name }} ({{ $criterion->attribute }})</small>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($alternatives as $alternative)
                        <tr>
                            <td><strong>{{ $alternative->code }}</strong> — {{ $alternative->name }}</td>
                            @foreach ($criteria as $criterion)
                                <td>
                                    <input type="number" step="any" min="0" required
                                           name="scores[{{ $alternative->id }}][{{ $criterion->id }}]"
                                           value="{{ old("scores.{$alternative->id}.{$criterion->id}", $scores["{$alternative->id}-{$criterion->id}"] ?? '') }}">
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p><button class="btn" type="submit">Simpan Matriks</button>
               <a class="btn" href="{{ route('topsis.index') }}">Hitung TOPSIS</a></p>
        </form>
    @endif
@endsection
