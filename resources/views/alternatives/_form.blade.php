@php
    // $prefix: awalan id unik agar beberapa modal di satu halaman tidak berbenturan.
    // $useOld: false untuk modal ubah yang BUKAN tujuan redirect validasi,
    //          supaya isian gagal dari alternatif lain tidak bocor ke modal ini.
    $p = $prefix ?? '';
    $val = fn ($field, $default) => ($useOld ?? true) ? old($field, $default) : $default;
@endphp
<label for="{{ $p }}code">Kode</label>
<input id="{{ $p }}code" name="code" value="{{ $val('code', $alternative->code) }}" placeholder="mis. A1" required>

<label for="{{ $p }}name">Nama Fitur SIAT</label>
<input id="{{ $p }}name" name="name" value="{{ $val('name', $alternative->name) }}" required>

<label for="{{ $p }}description">Keterangan</label>
<textarea id="{{ $p }}description" name="description" rows="3">{{ $val('description', $alternative->description) }}</textarea>
