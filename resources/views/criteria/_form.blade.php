@php
    // $prefix: awalan id unik agar beberapa modal di satu halaman tidak berbenturan.
    // $useOld: false untuk modal ubah yang BUKAN tujuan redirect validasi,
    //          supaya isian gagal dari kriteria lain tidak bocor ke modal ini.
    $p = $prefix ?? '';
    $val = fn ($field, $default) => ($useOld ?? true) ? old($field, $default) : $default;
@endphp
<label for="{{ $p }}code">Kode</label>
<input id="{{ $p }}code" name="code" value="{{ $val('code', $criterion->code) }}" placeholder="mis. C1" required>

<label for="{{ $p }}name">Nama Kriteria</label>
<input id="{{ $p }}name" name="name" value="{{ $val('name', $criterion->name) }}" required>

<label for="{{ $p }}weight">Bobot (%)</label>
<input id="{{ $p }}weight" name="weight" type="number" step="0.01" min="0.01" max="100"
       value="{{ $val('weight', $criterion->weight) }}" required>

<label for="{{ $p }}attribute">Atribut</label>
<select id="{{ $p }}attribute" name="attribute" required>
    <option value="benefit" @selected($val('attribute', $criterion->attribute) === 'benefit')>Benefit (semakin besar semakin baik)</option>
    <option value="cost" @selected($val('attribute', $criterion->attribute) === 'cost')>Cost (semakin kecil semakin baik)</option>
</select>

<label for="{{ $p }}description">Pedoman Skor / Keterangan</label>
<textarea id="{{ $p }}description" name="description" rows="3">{{ $val('description', $criterion->description) }}</textarea>
