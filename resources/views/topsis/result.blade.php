@extends('layouts.app')

@section('title', 'Hasil TOPSIS')

@section('content')
    <div class="print-only print-head">
        <div class="print-title">SPK Prioritas Perbaikan Fitur SIAT — Metode TOPSIS</div>
        <div class="print-meta">Laporan hasil perhitungan &middot; dicetak {{ now()->format('d-m-Y H:i') }}</div>
    </div>

    <div class="page-head">
        <div>
            <h1>Hasil Perhitungan TOPSIS</h1>
            <p class="sub">Seluruh angka di halaman ini dihitung oleh mesin TOPSIS Python dan ditampilkan langkah demi langkah.</p>
        </div>
        <div class="actions">
            <button class="btn btn-ghost" type="button" id="btn-print-report">Cetak Laporan</button>
            <button class="btn" type="button" id="btn-export-csv">Unduh CSV</button>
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
            <div class="stat stat-priority">
                <div class="label">Prioritas #1 Saat Ini</div>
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
                            <td><span class="chip">{{ $row['code'] }}</span> <strong>{{ $altByCode[$row['code']]->name ?? $row['name'] }}</strong>@if ($row['rank'] === 1) <span class="badge badge-priority">Prioritas Utama</span>@endif</td>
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

    @php
        $csvCriteria = $criteria->map(fn ($c) => ['code' => $c->code, 'name' => $c->name, 'attribute' => $c->attribute, 'weight' => (float) $c->weight])->values();
        $csvAlternatives = $alternatives->map(fn ($a) => ['code' => $a->code, 'name' => $a->name])->values();
        $csvMatrix = $result['decision_matrix'];
        $csvDistances = $result['distances'];
        $csvRanking = $result['ranking'];
    @endphp
    <script>
    (function () {
        var criteria = @json($csvCriteria);
        var alternatives = @json($csvAlternatives);
        var decisionMatrix = @json($csvMatrix);
        var distances = @json($csvDistances);
        var ranking = @json($csvRanking);

        function cell(value) {
            var text = String(value === null || value === undefined ? '' : value);
            return /[",\n]/.test(text) ? '"' + text.replace(/"/g, '""') + '"' : text;
        }
        function row(values) { return values.map(cell).join(','); }

        document.getElementById('btn-print-report').addEventListener('click', function () {
            window.print();
        });

        document.getElementById('btn-export-csv').addEventListener('click', function () {
            var lines = [];
            lines.push(row(['SPK Prioritas Perbaikan Fitur SIAT - Metode TOPSIS']));
            lines.push('');
            lines.push(row(['Kriteria', 'Nama', 'Atribut', 'Bobot (%)']));
            criteria.forEach(function (c) { lines.push(row([c.code, c.name, c.attribute, c.weight])); });
            lines.push('');
            lines.push(row(['Matriks Keputusan'].concat(criteria.map(function (c) { return c.code; }))));
            alternatives.forEach(function (a) {
                lines.push(row([a.code + ' - ' + a.name].concat(criteria.map(function (c) {
                    return decisionMatrix[a.code] ? decisionMatrix[a.code][c.code] : '';
                }))));
            });
            lines.push('');
            lines.push(row(['Peringkat', 'Kode', 'Alternatif', 'D+', 'D-', 'Nilai Preferensi (V)']));
            ranking.forEach(function (r) {
                var d = distances[r.code] || {};
                lines.push(row([r.rank, r.code, r.name, d.d_plus, d.d_minus, r.value]));
            });

            var blob = new Blob(['\ufeff' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8' });
            var url = URL.createObjectURL(blob);
            var link = document.createElement('a');
            link.href = url;
            link.download = 'hasil-topsis-siat.csv';
            document.body.appendChild(link);
            link.click();
            link.remove();
            URL.revokeObjectURL(url);
        });
    })();
    </script>
@endsection
