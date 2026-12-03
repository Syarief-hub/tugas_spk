@extends('layouts.app')

@section('title', 'Kriteria')

@section('content')
    <h1>Kriteria</h1>
    <p><a class="btn" href="{{ route('criteria.create') }}">Tambah Kriteria</a></p>

    @if ($criteria->isEmpty())
        <p class="muted">Belum ada kriteria. Tambahkan kriteria hasil kuesioner Anda.</p>
    @else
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
                        <td>{{ $criterion->code }}</td>
                        <td>{{ $criterion->name }}</td>
                        <td class="num">{{ rtrim(rtrim(number_format($criterion->weight, 2, ',', '.'), '0'), ',') }}</td>
                        <td>{{ $criterion->attribute === 'benefit' ? 'Benefit' : 'Cost' }}</td>
                        <td>{{ $criterion->description }}</td>
                        <td>
                            <a href="{{ route('criteria.edit', $criterion) }}">Ubah</a>
                            <form method="POST" action="{{ route('criteria.destroy', $criterion) }}"
                                  style="display:inline" onsubmit="return confirm('Hapus kriteria ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="2">Total Bobot</th>
                    <th class="num">{{ rtrim(rtrim(number_format($totalWeight, 2, ',', '.'), '0'), ',') }}</th>
                    <th colspan="3" class="muted">Total harus 100 agar perhitungan dapat dijalankan.</th>
                </tr>
            </tfoot>
        </table>
    @endif
@endsection
