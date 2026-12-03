@extends('layouts.app')

@section('title', 'Kriteria')

@section('content')
    <div class="page-head">
        <div>
            <h1>Kriteria</h1>
            <p class="sub">Kriteria penilaian hasil kuesioner beserta bobot dan atributnya. Total bobot harus tepat 100 agar perhitungan TOPSIS dapat dijalankan.</p>
        </div>
        <div class="actions">
            <a class="btn" href="{{ route('criteria.create') }}">Tambah Kriteria</a>
        </div>
    </div>

    @if ($criteria->isEmpty())
        <div class="card"><p class="muted" style="margin:0">Belum ada kriteria. Tambahkan kriteria hasil kuesioner Anda.</p></div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th><th>Nama</th><th class="num">Bobot (%)</th>
                        <th>Atribut</th><th>Pedoman Skor / Keterangan</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($criteria as $criterion)
                        <tr>
                            <td><span class="chip">{{ $criterion->code }}</span></td>
                            <td><strong>{{ $criterion->name }}</strong></td>
                            <td class="num">{{ rtrim(rtrim(number_format($criterion->weight, 2, ',', '.'), '0'), ',') }}</td>
                            <td>
                                @if ($criterion->attribute === 'benefit')
                                    <span class="badge badge-benefit">Benefit</span>
                                @else
                                    <span class="badge badge-cost">Cost</span>
                                @endif
                            </td>
                            <td>{{ $criterion->description }}</td>
                            <td class="actions-cell">
                                <a class="btn btn-ghost btn-sm" href="{{ route('criteria.edit', $criterion) }}">Ubah</a>
                                <form method="POST" action="{{ route('criteria.destroy', $criterion) }}"
                                      style="display:inline" onsubmit="return confirm('Hapus kriteria ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2">Total Bobot</th>
                        <th class="num">{{ rtrim(rtrim(number_format($totalWeight, 2, ',', '.'), '0'), ',') }}</th>
                        <th colspan="3">
                            @if ((float) $totalWeight === 100.0)
                                <span class="badge badge-ok">Siap dihitung</span>
                            @else
                                <span class="badge badge-warn">Belum 100, perhitungan belum dapat dijalankan</span>
                            @endif
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>
    @endif
@endsection
