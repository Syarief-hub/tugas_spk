@extends('layouts.app')

@section('title', 'Alternatif')

@section('content')
    <h1>Alternatif (Fitur SIAT)</h1>
    <p><a class="btn" href="{{ route('alternatives.create') }}">Tambah Alternatif</a></p>

    @if ($alternatives->isEmpty())
        <p class="muted">Belum ada alternatif. Tambahkan fitur SIAT hasil kuesioner Anda.</p>
    @else
        <table>
            <thead>
                <tr><th>Kode</th><th>Nama Fitur</th><th>Keterangan</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach ($alternatives as $alternative)
                    <tr>
                        <td>{{ $alternative->code }}</td>
                        <td>{{ $alternative->name }}</td>
                        <td>{{ $alternative->description }}</td>
                        <td>
                            <a href="{{ route('alternatives.edit', $alternative) }}">Ubah</a>
                            <form method="POST" action="{{ route('alternatives.destroy', $alternative) }}"
                                  style="display:inline" onsubmit="return confirm('Hapus alternatif ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
