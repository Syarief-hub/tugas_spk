@extends('layouts.app')

@section('title', 'Kriteria')

@section('content')
    <div class="page-head">
        <div>
            <h1>Kriteria</h1>
            <p class="sub">Kriteria penilaian hasil kuesioner beserta bobot dan atributnya. Total bobot harus tepat 100 agar perhitungan TOPSIS dapat dijalankan.</p>
        </div>
        <div class="actions">
            <button class="btn" type="button" data-modal-open="modal-create-criteria">Tambah Kriteria</button>
        </div>
    </div>

    @if ($criteria->isEmpty())
        <div class="empty-state">
            <h2>Belum ada kriteria</h2>
            <p>Tambahkan kriteria hasil kuesioner Anda untuk memulai penilaian.</p>
            <button class="btn" type="button" data-modal-open="modal-create-criteria">Tambah Kriteria</button>
        </div>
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
                                <button class="btn btn-ghost btn-sm" type="button" data-modal-open="modal-edit-criteria-{{ $criterion->id }}">Ubah</button>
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

    {{-- ===== Modal tambah kriteria ===== --}}
    <dialog class="modal" id="modal-create-criteria">
        <div class="modal-head">
            <h2>Tambah Kriteria</h2>
            <button type="button" class="modal-close" data-modal-close aria-label="Tutup">&times;</button>
        </div>
        <div class="modal-body">
            @if (session('modal') === 'modal-create-criteria' && $errors->any())
                <div class="modal-errors"><strong>Periksa isian berikut:</strong>
                    <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            <form method="POST" action="{{ route('criteria.store') }}">
                @csrf
                @include('criteria._form', ['criterion' => new \App\Models\Criterion, 'prefix' => 'c-create-', 'useOld' => session('modal') === 'modal-create-criteria'])
                <div class="form-actions">
                    <button class="btn" type="submit">Simpan</button>
                    <button class="btn btn-ghost" type="button" data-modal-close>Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- ===== Modal ubah kriteria (satu per baris) ===== --}}
    @foreach ($criteria as $criterion)
        <dialog class="modal" id="modal-edit-criteria-{{ $criterion->id }}">
            <div class="modal-head">
                <h2>Ubah Kriteria {{ $criterion->code }}</h2>
                <button type="button" class="modal-close" data-modal-close aria-label="Tutup">&times;</button>
            </div>
            <div class="modal-body">
                @if (session('modal') === 'modal-edit-criteria-'.$criterion->id && $errors->any())
                    <div class="modal-errors"><strong>Periksa isian berikut:</strong>
                        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('criteria.update', $criterion) }}">
                    @csrf @method('PUT')
                    @include('criteria._form', ['criterion' => $criterion, 'prefix' => 'c-edit-'.$criterion->id.'-', 'useOld' => session('modal') === 'modal-edit-criteria-'.$criterion->id])
                    <div class="form-actions">
                        <button class="btn" type="submit">Simpan Perubahan</button>
                        <button class="btn btn-ghost" type="button" data-modal-close>Batal</button>
                    </div>
                </form>
            </div>
        </dialog>
    @endforeach
@endsection
