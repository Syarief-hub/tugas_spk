@extends('layouts.app')

@section('title', 'Alternatif')

@section('content')
    <div class="page-head">
        <div>
            <h1>Alternatif (Fitur SIAT)</h1>
            <p class="sub">Fitur-fitur SIAT yang dinilai dan akan diperingkatkan prioritas perbaikannya.</p>
        </div>
        <div class="actions">
            <a class="btn" href="{{ route('alternatives.create') }}">Tambah Alternatif</a>
        </div>
    </div>

    @if ($alternatives->isEmpty())
        <div class="card"><p class="muted" style="margin:0">Belum ada alternatif. Tambahkan fitur SIAT hasil kuesioner Anda.</p></div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Kode</th><th>Nama Fitur</th><th>Keterangan</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($alternatives as $alternative)
                        <tr>
                            <td><span class="chip">{{ $alternative->code }}</span></td>
                            <td><strong>{{ $alternative->name }}</strong></td>
                            <td>{{ $alternative->description }}</td>
                            <td class="actions-cell">
                                <a class="btn btn-ghost btn-sm" href="{{ route('alternatives.edit', $alternative) }}">Ubah</a>
                                <form method="POST" action="{{ route('alternatives.destroy', $alternative) }}"
                                      style="display:inline" onsubmit="return confirm('Hapus alternatif ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
