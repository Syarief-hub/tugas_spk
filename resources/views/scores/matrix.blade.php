@extends('layouts.app')

@section('title', 'Matriks Keputusan')

@section('content')
    <div class="page-head">
        <div>
            <h1>Matriks Keputusan</h1>
            <p class="sub">Isi nilai setiap alternatif (baris) untuk setiap kriteria (kolom), lalu simpan.</p>
        </div>
    </div>

    @if ($criteria->isEmpty() || $alternatives->isEmpty())
        <div class="empty-state">
            <h2>Matriks belum bisa diisi</h2>
            <p>Isi kriteria dan alternatif terlebih dahulu, baru nilai setiap fitur untuk setiap kriteria.</p>
            <a class="btn" href="{{ route('criteria.index') }}">Isi Kriteria</a>
            <a class="btn btn-ghost" href="{{ route('alternatives.index') }}" style="margin-left:.5rem">Isi Alternatif</a>
        </div>
    @else
        <form method="POST" action="{{ route('scores.store') }}">
            @csrf
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            @foreach ($criteria as $criterion)
                                <th class="num">{{ $criterion->code }}<br>
                                    <small style="text-transform:none; letter-spacing:0">{{ $criterion->name }}
                                        @if ($criterion->attribute === 'benefit')
                                            <span class="badge badge-benefit">Benefit</span>
                                        @else
                                            <span class="badge badge-cost">Cost</span>
                                        @endif
                                    </small>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($alternatives as $alternative)
                            <tr>
                                <td><span class="chip">{{ $alternative->code }}</span> <strong>{{ $alternative->name }}</strong></td>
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
            </div>
            <div class="form-actions">
                <button class="btn" type="submit">Simpan Matriks</button>
                <a class="btn btn-ghost" href="{{ route('topsis.index') }}">Hitung TOPSIS</a>
            </div>
        </form>
    @endif
@endsection
