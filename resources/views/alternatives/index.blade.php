@extends('layouts.app')

@section('title', 'Alternatif')

@section('content')
    <div class="page-head">
        <div>
            <h1>Alternatif (Fitur SIAT)</h1>
            <p class="sub">Fitur-fitur SIAT yang dinilai dan akan diperingkatkan prioritas perbaikannya.</p>
        </div>
        <div class="actions">
            <button class="btn" type="button" data-modal-open="modal-create-alternative">Tambah Alternatif</button>
        </div>
    </div>

    @if ($alternatives->isEmpty())
        <div class="empty-state">
            <h2>Belum ada alternatif</h2>
            <p>Tambahkan fitur SIAT hasil kuesioner Anda untuk dinilai prioritas perbaikannya.</p>
            <button class="btn" type="button" data-modal-open="modal-create-alternative">Tambah Alternatif</button>
        </div>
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
                                <button class="btn btn-ghost btn-sm" type="button" data-modal-open="modal-edit-alternative-{{ $alternative->id }}">Ubah</button>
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

    {{-- ===== Modal tambah alternatif ===== --}}
    <dialog class="modal" id="modal-create-alternative">
        <div class="modal-head">
            <h2>Tambah Alternatif</h2>
            <button type="button" class="modal-close" data-modal-close aria-label="Tutup">&times;</button>
        </div>
        <div class="modal-body">
            @if (session('modal') === 'modal-create-alternative' && $errors->any())
                <div class="modal-errors"><strong>Periksa isian berikut:</strong>
                    <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            <form method="POST" action="{{ route('alternatives.store') }}">
                @csrf
                @include('alternatives._form', ['alternative' => new \App\Models\Alternative, 'prefix' => 'a-create-', 'useOld' => session('modal') === 'modal-create-alternative'])
                <div class="form-actions">
                    <button class="btn" type="submit">Simpan</button>
                    <button class="btn btn-ghost" type="button" data-modal-close>Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- ===== Modal ubah alternatif (satu per baris) ===== --}}
    @foreach ($alternatives as $alternative)
        <dialog class="modal" id="modal-edit-alternative-{{ $alternative->id }}">
            <div class="modal-head">
                <h2>Ubah Alternatif {{ $alternative->code }}</h2>
                <button type="button" class="modal-close" data-modal-close aria-label="Tutup">&times;</button>
            </div>
            <div class="modal-body">
                @if (session('modal') === 'modal-edit-alternative-'.$alternative->id && $errors->any())
                    <div class="modal-errors"><strong>Periksa isian berikut:</strong>
                        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('alternatives.update', $alternative) }}">
                    @csrf @method('PUT')
                    @include('alternatives._form', ['alternative' => $alternative, 'prefix' => 'a-edit-'.$alternative->id.'-', 'useOld' => session('modal') === 'modal-edit-alternative-'.$alternative->id])
                    <div class="form-actions">
                        <button class="btn" type="submit">Simpan Perubahan</button>
                        <button class="btn btn-ghost" type="button" data-modal-close>Batal</button>
                    </div>
                </form>
            </div>
        </dialog>
    @endforeach
@endsection
