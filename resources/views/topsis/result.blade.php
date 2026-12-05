@extends('layouts.app')

@section('title', 'Hasil TOPSIS')

@section('content')
    <div class="page-head">
        <div>
            <h1>Hasil Perhitungan TOPSIS</h1>
            <p class="sub">Seluruh angka di halaman ini dihitung oleh mesin TOPSIS Python dan ditampilkan langkah demi langkah.</p>
        </div>
    </div>

    @php
        $fmt = fn ($v) => number_format((float) $v, 4, ',', '.');
        $critCodes = $criteria->pluck('code')->all();
        $altByCode = $alternatives->keyBy('code');
        $top = $result['ranking'][0] ?? null;
    @endphp

    @if ($top)
        <div class="stats">
            <div class="stat">
                <div class="label">Peringkat 1</div>
                <div class="value" style="font-size:1.35rem">{{ $altByCode[$top['code']]->name ?? $top['name'] }}</div>
                <div class="hint">{{ $top['code'] }} &middot; prioritas perbaikan pertama</div>
            </div>
            <div class="stat">
                <div class="label">Nilai Preferensi Tertinggi</div>
                <div class="value">{{ $fmt($top['value']) }}</div>
                <div class="hint">Skala 0 sampai 1 &mdash; semakin dekat ke 1, semakin diprioritaskan</div>
            </div>
            <div class="stat">
                <div class="label">Alternatif Dinilai</div>
                <div class="value">{{ count($result['ranking']) }}</div>
                <div class="hint">{{ $criteria->count() }} kriteria &middot; total bobot 100</div>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="step-title"><span class="step-num">1</span><h2>Matriks Keputusan</h2></div>
        <div class="table-wrap" style="margin-bottom:0">
            <table>
                <thead>
                    <tr><th>Alternatif</th>
                        @foreach ($criteria as $criterion)
                            <th class="num">{{ $criterion->code }}
                                @if ($criterion->attribute === 'benefit')
                                    <span class="badge badge-benefit">B</span>
                                @else
                                    <span class="badge badge-cost">C</span>
                                @endif
                                <br><small style="text-transform:none; letter-spacing:0">bobot {{ rtrim(rtrim(number_format($criterion->weight, 2, ',', '.'), '0'), ',') }}%</small>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($alternatives as $alternative)
                        <tr>
                            <td><span class="chip">{{ $alternative->code }}</span> <strong>{{ $alternative->name }}</strong></td>
                            @foreach ($critCodes as $code)
                                <td class="num">{{ $fmt($result['decision_matrix'][$alternative->code][$code] ?? 0) }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="step-title"><span class="step-num">2</span><h2>Matriks Ternormalisasi (R)</h2></div>
        <div class="table-wrap" style="margin-bottom:0">
            <table>
                <thead>
                    <tr><th>Alternatif</th>
                        @foreach ($critCodes as $code)<th class="num">{{ $code }}</th>@endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($alternatives as $alternative)
                        <tr>
                            <td><span class="chip">{{ $alternative->code }}</span></td>
                            @foreach ($critCodes as $code)
                                <td class="num">{{ $fmt($result['normalized_matrix'][$alternative->code][$code] ?? 0) }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="step-title"><span class="step-num">3</span><h2>Matriks Ternormalisasi Terbobot (Y)</h2></div>
        <div class="table-wrap" style="margin-bottom:0">
            <table>
                <thead>
                    <tr><th>Alternatif</th>
                        @foreach ($critCodes as $code)<th class="num">{{ $code }}</th>@endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($alternatives as $alternative)
                        <tr>
                            <td><span class="chip">{{ $alternative->code }}</span></td>
                            @foreach ($critCodes as $code)
                                <td class="num">{{ $fmt($result['weighted_matrix'][$alternative->code][$code] ?? 0) }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="step-title"><span class="step-num">4</span><h2>Solusi Ideal Positif (A+) dan Negatif (A-)</h2></div>
        <div class="table-wrap" style="margin-bottom:0">
            <table>
                <thead>
                    <tr><th>Solusi Ideal</th>
                        @foreach ($critCodes as $code)<th class="num">{{ $code }}</th>@endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="badge badge-benefit">A+ Positif</span></td>
                        @foreach ($critCodes as $code)
                            <td class="num">{{ $fmt($result['ideal_positive'][$code] ?? 0) }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td><span class="badge badge-cost">A- Negatif</span></td>
                        @foreach ($critCodes as $code)
                            <td class="num">{{ $fmt($result['ideal_negative'][$code] ?? 0) }}</td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="step-title"><span class="step-num">5</span><h2>Jarak Solusi Ideal, Nilai Preferensi, dan Peringkat</h2></div>
        <div class="table-wrap" style="margin-bottom:0">
            <table>
                <thead>
                    <tr><th>Peringkat</th><th>Alternatif</th>
                        <th class="num">D+</th><th class="num">D-</th>
                        <th style="min-width:170px">Nilai Preferensi (V)</th></tr>
                </thead>
                <tbody>
                    @foreach ($result['ranking'] as $row)
                        <tr class="{{ $row['rank'] === 1 ? 'row-top' : '' }}">
                            <td><span class="rank rank-{{ $row['rank'] <= 3 ? $row['rank'] : 'x' }}">{{ $row['rank'] }}</span></td>
                            <td><span class="chip">{{ $row['code'] }}</span> <strong>{{ $altByCode[$row['code']]->name ?? $row['name'] }}</strong></td>
                            <td class="num">{{ $fmt($result['distances'][$row['code']]['d_plus']) }}</td>
                            <td class="num">{{ $fmt($result['distances'][$row['code']]['d_minus']) }}</td>
                            <td>
                                <div style="display:flex; align-items:center; gap:.6rem">
                                    <strong style="font-variant-numeric:tabular-nums">{{ $fmt($row['value']) }}</strong>
                                    <div class="vbar" style="flex:1"><span style="width:{{ round(((float) $row['value']) * 100, 2) }}%"></span></div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if ($top)
        <div class="card conclusion">
            <h2>Kesimpulan</h2>
            <p style="margin-bottom:0">
                Prioritas perbaikan pertama adalah
                <strong>{{ $top['code'] }} — {{ $altByCode[$top['code']]->name ?? $top['name'] }}</strong>
                dengan nilai preferensi tertinggi sebesar <strong>{{ $fmt($top['value']) }}</strong>.
                Semakin besar nilai V (semakin dekat ke 1), semakin dekat alternatif tersebut
                dengan solusi ideal positif.
            </p>
        </div>
    @endif
@endsection
