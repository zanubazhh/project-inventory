<div>
    <label>Nama Barang</label><br>

    <input type="text"
        name="nama"
        value="{{ old('nama', $barang->nama ?? '') }}"
        required>

    @error('nama')
        <small style="color:red">{{ $message }}</small>
    @enderror
</div>

<br>

<div>
    <label>Jenis Barang</label><br>

    <select name="jenis" required>
        <option value="">-- Pilih Jenis --</option>

        <option value="B"
            {{ old('jenis', $barang->jenis ?? '') == 'B' ? 'selected' : '' }}>
            Bahan Baku
        </option>

        <option value="P"
            {{ old('jenis', $barang->jenis ?? '') == 'P' ? 'selected' : '' }}>
            Produk Jual
        </option>
    </select>

    @error('jenis')
        <small style="color:red">{{ $message }}</small>
    @enderror
</div>

<br>

<div>
    <label>Satuan</label><br>

    <select name="idsatuan" required>
        <option value="">-- Pilih Satuan --</option>

        @foreach($satuan as $item)
            <option value="{{ $item->idsatuan }}"
                {{ old('idsatuan', $barang->idsatuan ?? '') == $item->idsatuan ? 'selected' : '' }}>

                {{ $item->nama_satuan }}

            </option>
        @endforeach
    </select>

    @error('idsatuan')
        <small style="color:red">{{ $message }}</small>
    @enderror
</div>

<br>

<div>
    <label>Harga</label><br>

    <input type="number"
        name="harga"
        min="0"
        value="{{ old('harga', $barang->harga ?? '') }}"
        required>

    @error('harga')
        <small style="color:red">{{ $message }}</small>
    @enderror
</div>

<br>

<div>
    <label>Status</label><br>

    <select name="status" required>
        <option value="1"
            {{ old('status', $barang->status ?? '1') == '1' ? 'selected' : '' }}>
            Aktif
        </option>

        <option value="0"
            {{ old('status', $barang->status ?? '') == '0' ? 'selected' : '' }}>
            Nonaktif
        </option>
    </select>

    @error('status')
        <small style="color:red">{{ $message }}</small>
    @enderror
</div>
