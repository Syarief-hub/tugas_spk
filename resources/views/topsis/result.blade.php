@extends('layouts.app')

@section('title', 'Hasil TOPSIS')

@section('content')
    <h1>Hasil Perhitungan TOPSIS</h1>
    <p class="muted">Seluruh angka di halaman ini dihitung oleh mesin TOPSIS Python.</p>

    @php
        $fmt = fn ($v) => number_format((float) $v, 4, ',', '.');
        $critCodes = $criteria->pluck('code')->all();
        $altByCode = $alternatives->keyBy('code');
    @endphp

    <h2>Langkah 1 — Matriks Keputusan</h2>
    <table>
        <thead>
            <tr><th>Alternatif</th>
                @foreach ($criteria as $criterion)
                    <th class="num">{{ $criterion->code }} ({{ $criterion->attribute }}, bobot {{ rtrim(rtrim(number_format($criterion->weight, 2, ',', '.'), '0'), ',') }}%)</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($alternatives as $alternative)
                <tr>
                    <td><strong>{{ $alternative->code }}</strong> — {{ $alternative->name }}</td>
                    @foreach ($critCodes as $code)
                        <td class="num">{{ $fmt($result['decision_matrix'][$alternative->code][$code] ?? 0) }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Langkah 2 — Matriks Ternormalisasi (R)</h2>
    <table>
        <thead>
            <tr><th>Alternatif</th>
                @foreach ($critCodes as $code)<th class="num">{{ $code }}</th>@endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($alternatives as $alternative)
                <tr>
                    <td><strong>{{ $alternative->code }}</strong></td>
                    @foreach ($critCodes as $code)
                        <td class="num">{{ $fmt($result['normalized_matrix'][$alternative->code][$code] ?? 0) }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Langkah 3 — Matriks Ternormalisasi Terbobot (Y)</h2>
    <table>
        <thead>
            <tr><th>Alternatif</th>
                @foreach ($critCodes as $code)<th class="num">{{ $code }}</th>@endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($alternatives as $alternative)
                <tr>
                    <td><strong>{{ $alternative->code }}</strong></td>
                    @foreach ($critCodes as $code)
                        <td class="num">{{ $fmt($result['weighted_matrix'][$alternative->code][$code] ?? 0) }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Langkah 4 — Solusi Ideal Positif (A+) dan Negatif (A-)</h2>
    <table>
        <thead>
            <tr><th>Solusi Ideal</th>
                @foreach ($critCodes as $code)<th class="num">{{ $code }}</th>@endforeach
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>A+</strong></td>
                @foreach ($critCodes as $code)
                    <td class="num">{{ $fmt($result['ideal_positive'][$code] ?? 0) }}</td>
                @endforeach
            </tr>
            <tr>
                <td><strong>A-</strong></td>
                @foreach ($critCodes as $code)
                    <td class="num">{{ $fmt($result['ideal_negative'][$code] ?? 0) }}</td>
                @endforeach
            </tr>
        </tbody>
    </table>

    <h2>Langkah 5 — Jarak Solusi Ideal, Nilai Preferensi, dan Peringkat</h2>
    <table>
        <thead>
            <tr><th class="num">Peringkat</th><th>Alternatif</th>
                <th class="num">D+</th><th class="num">D-</th><th class="num">Nilai Preferensi (V)</th></tr>
        </thead>
        <tbody>
            @foreach ($result['ranking'] as $row)
                <tr>
                    <td class="num">{{ $row['rank'] }}</td>
                    <td><strong>{{ $row['code'] }}</strong> — {{ $altByCode[$row['code']]->name ?? $row['name'] }}</td>
                    <td class="num">{{ $fmt($result['distances'][$row['code']]['d_plus']) }}</td>
                    <td class="num">{{ $fmt($result['distances'][$row['code']]['d_minus']) }}</td>
                    <td class="num"><strong>{{ $fmt($row['value']) }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @php $top = $result['ranking'][0] ?? null; @endphp
    @if ($top)
        <div class="card">
            <h2 style="margin-top:0">Kesimpulan</h2>
            <p>
                Prioritas perbaikan pertama adalah
                <strong>{{ $top['code'] }} — {{ $altByCode[$top['code']]->name ?? $top['name'] }}</strong>
                dengan nilai preferensi tertinggi sebesar <strong>{{ $fmt($top['value']) }}</strong>.
                Semakin besar nilai V (semakin dekat ke 1), semakin dekat alternatif tersebut
                dengan solusi ideal positif.
            </p>
        </div>
    @endif
@endsection
