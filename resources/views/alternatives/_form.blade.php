<label for="code">Kode</label>
<input id="code" name="code" value="{{ old('code', $alternative->code) }}" placeholder="mis. A1" required>

<label for="name">Nama Fitur SIAT</label>
<input id="name" name="name" value="{{ old('name', $alternative->name) }}" required>

<label for="description">Keterangan</label>
<textarea id="description" name="description" rows="3">{{ old('description', $alternative->description) }}</textarea>
