<label for="code">Kode</label>
<input id="code" name="code" value="{{ old('code', $criterion->code) }}" placeholder="mis. C1" required>

<label for="name">Nama Kriteria</label>
<input id="name" name="name" value="{{ old('name', $criterion->name) }}" required>

<label for="weight">Bobot (%)</label>
<input id="weight" name="weight" type="number" step="0.01" min="0.01" max="100"
       value="{{ old('weight', $criterion->weight) }}" required>

<label for="attribute">Atribut</label>
<select id="attribute" name="attribute" required>
    <option value="benefit" @selected(old('attribute', $criterion->attribute) === 'benefit')>Benefit (semakin besar semakin baik)</option>
    <option value="cost" @selected(old('attribute', $criterion->attribute) === 'cost')>Cost (semakin kecil semakin baik)</option>
</select>

<label for="description">Pedoman Skor / Keterangan</label>
<textarea id="description" name="description" rows="3">{{ old('description', $criterion->description) }}</textarea>
