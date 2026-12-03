
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $config['title'] ?? 'Master Data' }} - Blush & Bloom</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-image: url('{{ asset('images/bg-1.jpg') }}');
            background-size: cover;
            background-position: center;
            color: #49323d;
            padding: 35px;
        }

        .container {
            max-width: 1400px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h2 {
            font-size: 25px;
        }

        .total {
            background: #fce4ef;
            color: #c74780;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: bold;
        }

        .toolbar {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 10px;
        }

        .btn-tambah {
            background: #d95791;
            color: white;
            padding: 11px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .btn-tambah:hover {
            background: #c74780;
        }

        .table-wrapper {
            background: white;
            border-radius: 12px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #fff0f5;
            color: #b74479;
        }

        th, td {
            padding: 18px 20px;
            text-align: left;
            border-bottom: 1px solid #f5e3eb;
        }

        tbody tr:hover {
            background: #fff9fc;
        }

        .status {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .aktif {
            background: #e2f5e8;
            color: #16844b;
        }

        .nonaktif {
            background: #fce4e4;
            color: #c03939;
        }

        .aksi {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .btn-edit {
            background: #fff0d8;
            color: #a36a13;
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-hapus {
            background: #ffe3e3;
            color: #c03939;
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .success {
            background: #e2f5e8;
            color: #16844b;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error-alert {
            background: #ffe3e3;
            color: #c03939;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #999;
        }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            justify-content: center;
            align-items: center;
            z-index: 999;
            padding: 20px;
        }

        .modal-content {
            background: white;
            width: 500px;
            max-width: 100%;
            padding: 25px;
            border-radius: 14px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-content h2 {
            margin-bottom: 22px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        .form-control {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 14px;
        }

        .form-control:focus {
            outline: none;
            border-color: #d95791;
        }

        .error {
            color: red;
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
        }

        .btn-simpan {
            background: #d95791;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 7px;
            cursor: pointer;
        }

        .btn-batal {
            background: #eee;
            color: #49323d;
            border: none;
            padding: 11px 20px;
            border-radius: 7px;
            cursor: pointer;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            th, td {
                padding: 12px;
                white-space: nowrap;
            }
        }
    </style>
</head>

<body>

@php
    $isBarang = request()->routeIs('barang.*');
    $isRole = request()->routeIs('role.*');
    $isUser = request()->routeIs('user.*');
    $isSatuan = request()->routeIs('satuan.*');
    $isVendor = request()->routeIs('vendor.*');

    // Margin juga dikenali dari variabel master
    $isMargin = ($master ?? '') === 'margin'
        || request()->routeIs('margin.*');

    $records = $rows ?? $data ?? collect();
    $columns = $config['columns'] ?? [];
    $pageTitle = $config['title'] ?? 'Master Data';

    $satuanOptions = $satuan ?? collect();
    $barangForms = $barangForms ?? collect();
    $roleOptions = $roles ?? collect();
    $userOptions = $users ?? collect();

    $currentRole = strtolower(trim(
    auth()->user()->role?->nama_role ?? ''
    ));

    $isSuperAdmin = $currentRole === 'super admin';

    $hasCrud = $isSuperAdmin && (
    $isBarang || $isRole || $isUser
    || $isSatuan || $isVendor || $isMargin
    );
@endphp

</nav>

    <!-- HEADER -->

<div class="header">

    <span class="total">
        {{ count($records) }} Data
    </span>

</div>


    <!-- PESAN -->

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error-alert">
            {{ session('error') }}
        </div>
    @endif


    <!-- TOMBOL TAMBAH -->

    @if($hasCrud)

        <div class="toolbar">

            <button type="button"
                class="btn-tambah"
                onclick="openCreateModal()">

                + Tambah
                {{ $isBarang ? 'Barang' : ($isRole ? 'Role' : ($isUser ? 'User' : ($isSatuan ? 'Satuan' : ($isVendor ? 'Vendor' : 'Margin Penjualan')))) }}

            </button>

        </div>

    @endif


    <!-- TABEL DATA -->

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>

                    <th>No.</th>

                    @foreach($columns as $key => $label)
                        <th>{{ $label }}</th>
                    @endforeach

                    @if($hasCrud)
                        <th>Aksi</th>
                    @endif

                </tr>
            </thead>

            <tbody>

                @forelse($records as $index => $record)

                    <tr>

                        <td>{{ $index + 1 }}</td>


@foreach($columns as $key => $label)
    <td>
        @if($isBarang && $key === 'gambar')

            @php
                $fotoBarang = $barangForms->get($record->idbarang)?->gambar;
            @endphp

            @if($fotoBarang)
                <img
                    src="{{ asset('storage/' . $fotoBarang) }}"
                    alt="Foto Barang"
                    style="width:75px; height:75px; object-fit:cover; border-radius:10px;"
                >
            @else
                <span style="color:#999;">Belum ada foto</span>
            @endif

        @elseif($key === 'harga')

            Rp {{ number_format($record->$key, 0, ',', '.') }}

        @elseif($key === 'persen')

            {{ number_format($record->$key, 2, ',', '.') }}%

        @elseif($key === 'created_at' || $key === 'updated_at')

            {{ $record->$key
                ? \Carbon\Carbon::parse($record->$key)->format('d-m-Y H:i')
                : '-' }}

        @elseif($key === 'status')

            <span class="status {{ strtolower($record->$key) === 'aktif' ? 'aktif' : 'nonaktif' }}">
                {{ $record->$key }}
            </span>

        @else

            {{ $record->$key ?? '-' }}

        @endif
    </td>
@endforeach




                        <!-- AKSI BARANG -->

                        @if($hasCrud && $isBarang)

                            <td>
                                <div class="aksi">

                                    <button type="button"
                                        class="btn-edit"
                                        onclick="openEditModal('barang', '{{ $record->idbarang }}')">
                                        Ubah
                                    </button>

                                    <form action="{{ route('barang.destroy', $record->idbarang) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-hapus">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        @endif


                        <!-- AKSI ROLE -->

                        @if($hasCrud && $isRole)

                            <td>
                                <div class="aksi">

                                    <button type="button"
                                        class="btn-edit"
                                        onclick="openEditModal('role', '{{ $record->idrole }}')">
                                        Ubah
                                    </button>

                                    <form action="{{ route('role.destroy', $record->idrole) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus role ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-hapus">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        @endif


                        <!-- AKSI USER -->

                        @if($hasCrud && $isUser)

                            <td>
                                <div class="aksi">

                                    <button type="button"
                                        class="btn-edit"
                                        onclick="openEditModal('user', '{{ $record->iduser }}')">
                                        Ubah
                                    </button>

                                    <form action="{{ route('user.destroy', $record->iduser) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus user ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-hapus">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        @endif


                        <!-- AKSI SATUAN -->

                        @if($hasCrud && $isSatuan)

                            <td>
                                <div class="aksi">

                                    <button type="button"
                                        class="btn-edit"
                                        onclick="openEditModal('satuan', '{{ $record->idsatuan }}')">
                                        Ubah
                                    </button>

                                    <form action="{{ route('satuan.destroy', $record->idsatuan) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus satuan ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-hapus">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        @endif


                        <!-- AKSI VENDOR -->

                        @if($hasCrud && $isVendor)

                            <td>
                                <div class="aksi">

                                    <button type="button"
                                        class="btn-edit"
                                        onclick="openEditModal('vendor', '{{ $record->idvendor }}')">
                                        Ubah
                                    </button>

                                    <form action="{{ route('vendor.destroy', $record->idvendor) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus vendor ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-hapus">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        @endif


                        <!-- AKSI MARGIN PENJUALAN -->

                        @if($hasCrud && $isMargin)

                            <td>
                                <div class="aksi">

                                    <button type="button"
                                        class="btn-edit"
                                        onclick="openEditModal('margin', '{{ $record->idmargin_penjualan }}')">
                                        Ubah
                                    </button>

                                    <form action="{{ route('margin.destroy', $record->idmargin_penjualan) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus margin ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-hapus">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        @endif

                    </tr>

                @empty

                    <tr>
                        <td colspan="{{ count($columns) + ($hasCrud ? 2 : 1) }}"
                            class="empty">
                            Belum ada data.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>


<!-- ==========================================
     MODAL BARANG
========================================== -->

@if($hasCrud && $isBarang)

<div class="modal" id="modalCreateBarang">
    <div class="modal-content">

        <h2>Tambah Barang</h2>

        <form action="{{ route('barang.store') }}"
      method="POST"
      enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="form_type" value="barang_create">

            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" name="nama" class="form-control"
                    value="{{ old('nama') }}" required>
                @error('nama') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Jenis Barang</label>
                <select name="jenis" class="form-control" required>
                    <option value="">-- Pilih Jenis --</option>
                    <option value="B" {{ old('jenis') == 'B' ? 'selected' : '' }}>Bahan Baku</option>
                    <option value="P" {{ old('jenis') == 'P' ? 'selected' : '' }}>Produk Jual</option>
                </select>
                @error('jenis') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Satuan</label>
                <select name="idsatuan" class="form-control" required>
                    <option value="">-- Pilih Satuan --</option>
                    @foreach($satuanOptions as $item)
                        <option value="{{ $item->idsatuan }}"
                            {{ old('idsatuan') == $item->idsatuan ? 'selected' : '' }}>
                            {{ $item->nama_satuan }}
                        </option>
                    @endforeach
                </select>
                @error('idsatuan') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga" class="form-control"
                    min="0" value="{{ old('harga') }}" required>
                @error('harga') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                @error('status') <span class="error">{{ $message }}</span> @enderror
            </div>


<div class="form-group">
    <label>Foto Barang</label>

    <input
        type="file"
        name="gambar"
        class="form-control"
        accept="image/jpeg,image/png,image/webp"
    >

    <small style="color: #888;">
        Format JPG, PNG, atau WebP. Maksimal 2 MB.
    </small>

    @error('gambar')
        <span class="error">{{ $message }}</span>
    @enderror
</div>


            <div class="modal-actions">
                <button type="button" class="btn-batal" onclick="closeModal('modalCreateBarang')">Batal</button>
                <button type="submit" class="btn-simpan">Simpan</button>
            </div>
        </form>

    </div>
</div>

@foreach($records as $record)

    @php
        $formBarang = $barangForms->get($record->idbarang);
    @endphp

    @if($formBarang)

        <div class="modal" id="modalEditBarang{{ $record->idbarang }}">
            <div class="modal-content">

                <h2>Ubah Barang</h2>

               <form action="{{ route('barang.update', $record->idbarang) }}"
      method="POST"
      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="form_type" value="barang_update">
                    <input type="hidden" name="modal_id" value="{{ $record->idbarang }}">

                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text" name="nama" class="form-control"
                            value="{{ old('nama', $formBarang->nama) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Jenis Barang</label>
                        <select name="jenis" class="form-control" required>
                            <option value="B" {{ old('jenis', $formBarang->jenis) == 'B' ? 'selected' : '' }}>Bahan Baku</option>
                            <option value="P" {{ old('jenis', $formBarang->jenis) == 'P' ? 'selected' : '' }}>Produk Jual</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Satuan</label>
                        <select name="idsatuan" class="form-control" required>
                            @foreach($satuanOptions as $item)
                                <option value="{{ $item->idsatuan }}"
                                    {{ old('idsatuan', $formBarang->idsatuan) == $item->idsatuan ? 'selected' : '' }}>
                                    {{ $item->nama_satuan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Harga</label>
                        <input type="number" name="harga" class="form-control"
                            min="0" value="{{ old('harga', $formBarang->harga) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="1" {{ old('status', $formBarang->status) == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('status', $formBarang->status) == '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>


<div class="form-group">
    <label>Foto Barang</label>

    @if($formBarang->gambar)
        <div style="margin-bottom: 12px;">
            <img
                src="{{ asset('storage/' . $formBarang->gambar) }}"
                alt="Foto barang"
                style="
                    width: 120px;
                    height: 120px;
                    object-fit: cover;
                    border-radius: 12px;
                "
            >
        </div>
    @endif

    <input
        type="file"
        name="gambar"
        class="form-control"
        accept="image/jpeg,image/png,image/webp"
    >

    <small style="color: #888;">
        Kosongkan jika tidak ingin mengganti foto.
        Maksimal 2 MB.
    </small>

    @error('gambar')
        <span class="error">{{ $message }}</span>
    @enderror
</div>


                    <div class="modal-actions">
                        <button type="button" class="btn-batal"
                            onclick="closeEditModal('barang', '{{ $record->idbarang }}')">Batal</button>
                        <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                    </div>

                </form>

            </div>
        </div>

    @endif

@endforeach

@endif


<!-- ==========================================
     MODAL ROLE
========================================== -->

@if($hasCrud && $isRole)

<div class="modal" id="modalCreateRole">
    <div class="modal-content">

        <h2>Tambah Role</h2>

        <form action="{{ route('role.store') }}" method="POST">
            @csrf

            <input type="hidden" name="form_type" value="role_create">

            <div class="form-group">
                <label>Nama Role</label>
                <input type="text" name="nama_role" class="form-control"
                    value="{{ old('nama_role') }}" maxlength="100" required>
                @error('nama_role') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-batal" onclick="closeModal('modalCreateRole')">Batal</button>
                <button type="submit" class="btn-simpan">Simpan</button>
            </div>
        </form>

    </div>
</div>

@foreach($records as $record)

    <div class="modal" id="modalEditRole{{ $record->idrole }}">
        <div class="modal-content">

            <h2>Ubah Role</h2>

            <form action="{{ route('role.update', $record->idrole) }}" method="POST">
                @csrf
                @method('PUT')

                <input type="hidden" name="form_type" value="role_update">
                <input type="hidden" name="modal_id" value="{{ $record->idrole }}">

                <div class="form-group">
                    <label>Nama Role</label>
                    <input type="text" name="nama_role" class="form-control"
                        value="{{ old('nama_role', $record->nama_role) }}"
                        maxlength="100" required>
                    @error('nama_role') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn-batal"
                        onclick="closeEditModal('role', '{{ $record->idrole }}')">Batal</button>
                    <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                </div>
            </form>

        </div>
    </div>

@endforeach

@endif


<!-- ==========================================
     MODAL USER
========================================== -->

@if($hasCrud && $isUser)

<div class="modal" id="modalCreateUser">
    <div class="modal-content">

        <h2>Tambah User</h2>

        <form action="{{ route('user.store') }}" method="POST">
            @csrf

            <input type="hidden" name="form_type" value="user_create">

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control"
                    value="{{ old('username') }}" maxlength="45" required>
                @error('username') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control"
                    autocomplete="new-password" required>
                @error('password') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="idrole" class="form-control" required>
                    <option value="">-- Pilih Role --</option>
                    @foreach($roleOptions as $role)
                        <option value="{{ $role->idrole }}"
                            {{ old('idrole') == $role->idrole ? 'selected' : '' }}>
                            {{ $role->nama_role }}
                        </option>
                    @endforeach
                </select>
                @error('idrole') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-batal" onclick="closeModal('modalCreateUser')">Batal</button>
                <button type="submit" class="btn-simpan">Simpan</button>
            </div>
        </form>

    </div>
</div>

@foreach($records as $record)

    <div class="modal" id="modalEditUser{{ $record->iduser }}">
        <div class="modal-content">

            <h2>Ubah User</h2>

            <form action="{{ route('user.update', $record->iduser) }}" method="POST">
                @csrf
                @method('PUT')

                <input type="hidden" name="form_type" value="user_update">
                <input type="hidden" name="modal_id" value="{{ $record->iduser }}">

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control"
                        value="{{ old('username', $record->nama_user) }}"
                        maxlength="45" required>
                    @error('username') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Password Baru</label>
                    <input type="password" name="password" class="form-control"
                        placeholder="Kosongkan jika tidak ingin mengganti password"
                        autocomplete="new-password">
                    @error('password') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <select name="idrole" class="form-control" required>
                        <option value="">-- Pilih Role --</option>
                        @foreach($roleOptions as $role)
                            <option value="{{ $role->idrole }}"
                                {{ old('idrole', $record->idrole) == $role->idrole ? 'selected' : '' }}>
                                {{ $role->nama_role }}
                            </option>
                        @endforeach
                    </select>
                    @error('idrole') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn-batal"
                        onclick="closeEditModal('user', '{{ $record->iduser }}')">Batal</button>
                    <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                </div>
            </form>

        </div>
    </div>

@endforeach

@endif


<!-- ==========================================
     MODAL SATUAN
========================================== -->

@if($hasCrud && $isSatuan)

<div class="modal" id="modalCreateSatuan">
    <div class="modal-content">

        <h2>Tambah Satuan</h2>

        <form action="{{ route('satuan.store') }}" method="POST">
            @csrf

            <input type="hidden" name="form_type" value="satuan_create">

            <div class="form-group">
                <label>Nama Satuan</label>
                <input type="text" name="nama_satuan" class="form-control"
                    value="{{ old('nama_satuan') }}" maxlength="45" required>
                @error('nama_satuan') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                @error('status') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-batal" onclick="closeModal('modalCreateSatuan')">Batal</button>
                <button type="submit" class="btn-simpan">Simpan</button>
            </div>
        </form>

    </div>
</div>

@foreach($records as $record)

    <div class="modal" id="modalEditSatuan{{ $record->idsatuan }}">
        <div class="modal-content">

            <h2>Ubah Satuan</h2>

            <form action="{{ route('satuan.update', $record->idsatuan) }}" method="POST">
                @csrf
                @method('PUT')

                <input type="hidden" name="form_type" value="satuan_update">
                <input type="hidden" name="modal_id" value="{{ $record->idsatuan }}">

                <div class="form-group">
                    <label>Nama Satuan</label>
                    <input type="text" name="nama_satuan" class="form-control"
                        value="{{ old('nama_satuan', $record->nama_satuan) }}"
                        maxlength="45" required>
                    @error('nama_satuan') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="1"
                            {{ old('status', $record->status === 'Aktif' ? '1' : '0') == '1' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="0"
                            {{ old('status', $record->status === 'Aktif' ? '1' : '0') == '0' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>
                    @error('status') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn-batal"
                        onclick="closeEditModal('satuan', '{{ $record->idsatuan }}')">Batal</button>
                    <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                </div>
            </form>

        </div>
    </div>

@endforeach

@endif


<!-- ==========================================
     MODAL VENDOR
========================================== -->

@if($hasCrud && $isVendor)

<div class="modal" id="modalCreateVendor">
    <div class="modal-content">

        <h2>Tambah Vendor</h2>

        <form action="{{ route('vendor.store') }}" method="POST">
            @csrf

            <input type="hidden" name="form_type" value="vendor_create">

            <div class="form-group">
                <label>Nama Vendor</label>
                <input type="text" name="nama_vendor" class="form-control"
                    value="{{ old('nama_vendor') }}" maxlength="100" required>
                @error('nama_vendor') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Badan Hukum</label>
                <select name="badan_hukum" class="form-control" required>
                    <option value="">-- Pilih Badan Hukum --</option>
                    <option value="P" {{ old('badan_hukum') == 'P' ? 'selected' : '' }}>PT</option>
                    <option value="C" {{ old('badan_hukum') == 'C' ? 'selected' : '' }}>CV</option>
                    <option value="U" {{ old('badan_hukum') == 'U' ? 'selected' : '' }}>UD</option>
                    <option value="N" {{ old('badan_hukum') == 'N' ? 'selected' : '' }}>Non Badan Hukum</option>
                </select>
                @error('badan_hukum') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="A" {{ old('status', 'A') == 'A' ? 'selected' : '' }}>Aktif</option>
                    <option value="N" {{ old('status') == 'N' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                @error('status') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-batal" onclick="closeModal('modalCreateVendor')">Batal</button>
                <button type="submit" class="btn-simpan">Simpan</button>
            </div>
        </form>

    </div>
</div>

@foreach($records as $record)

    <div class="modal" id="modalEditVendor{{ $record->idvendor }}">
        <div class="modal-content">

            <h2>Ubah Vendor</h2>

            <form action="{{ route('vendor.update', $record->idvendor) }}" method="POST">
                @csrf
                @method('PUT')

                <input type="hidden" name="form_type" value="vendor_update">
                <input type="hidden" name="modal_id" value="{{ $record->idvendor }}">

                <div class="form-group">
                    <label>Nama Vendor</label>
                    <input type="text" name="nama_vendor" class="form-control"
                        value="{{ old('nama_vendor', $record->nama_vendor) }}"
                        maxlength="100" required>
                    @error('nama_vendor') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Badan Hukum</label>
                    <select name="badan_hukum" class="form-control" required>
                        <option value="P" {{ old('badan_hukum', $record->badan_hukum === 'PT' ? 'P' : '') == 'P' ? 'selected' : '' }}>PT</option>
                        <option value="C" {{ old('badan_hukum', $record->badan_hukum === 'CV' ? 'C' : '') == 'C' ? 'selected' : '' }}>CV</option>
                        <option value="U" {{ old('badan_hukum', $record->badan_hukum === 'UD' ? 'U' : '') == 'U' ? 'selected' : '' }}>UD</option>
                        <option value="N" {{ old('badan_hukum', $record->badan_hukum === 'Non Badan Hukum' ? 'N' : '') == 'N' ? 'selected' : '' }}>Non Badan Hukum</option>
                    </select>
                    @error('badan_hukum') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="A" {{ old('status', $record->status === 'Aktif' ? 'A' : '') == 'A' ? 'selected' : '' }}>Aktif</option>
                        <option value="N" {{ old('status', $record->status === 'Nonaktif' ? 'N' : '') == 'N' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn-batal"
                        onclick="closeEditModal('vendor', '{{ $record->idvendor }}')">Batal</button>
                    <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                </div>
            </form>

        </div>
    </div>

@endforeach

@endif


<!-- ==========================================
     MODAL MARGIN PENJUALAN
========================================== -->

@if($hasCrud && $isMargin)

<div class="modal" id="modalCreateMargin">
    <div class="modal-content">

        <h2>Tambah Margin Penjualan</h2>

        <form action="{{ route('margin.store') }}" method="POST">
            @csrf

            <input type="hidden" name="form_type" value="margin_create">

            <div class="form-group">
                <label>Persentase Margin (%)</label>
                <input type="number" name="persen" class="form-control"
                    step="0.01" min="0"
                    value="{{ old('persen') }}"
                    placeholder="Contoh: 20" required>
                @error('persen') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                @error('status') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Ditetapkan Oleh</label>
                <select name="iduser" class="form-control" required>
                    <option value="">-- Pilih User --</option>

                    @foreach($userOptions as $user)
                        <option value="{{ $user->iduser }}"
                            {{ old('iduser') == $user->iduser ? 'selected' : '' }}>
                            {{ $user->username }}
                        </option>
                    @endforeach

                </select>
                @error('iduser') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-batal"
                    onclick="closeModal('modalCreateMargin')">
                    Batal
                </button>

                <button type="submit" class="btn-simpan">
                    Simpan
                </button>
            </div>

        </form>

    </div>
</div>


<!-- MODAL UPDATE MARGIN -->

@foreach($records as $record)

    <div class="modal" id="modalEditMargin{{ $record->idmargin_penjualan }}">
        <div class="modal-content">

            <h2>Ubah Margin Penjualan</h2>

            <form action="{{ route('margin.update', $record->idmargin_penjualan) }}"
                method="POST">

                @csrf
                @method('PUT')

                <input type="hidden" name="form_type" value="margin_update">
                <input type="hidden" name="modal_id"
                    value="{{ $record->idmargin_penjualan }}">

                <div class="form-group">
                    <label>Persentase Margin (%)</label>

                    <input type="number"
                        name="persen"
                        class="form-control"
                        step="0.01"
                        min="0"
                        value="{{ old('persen', $record->persen) }}"
                        required>

                    @error('persen')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Status</label>

                    <select name="status" class="form-control" required>

                        <option value="1"
                            {{ old('status', $record->status === 'Aktif' ? '1' : '0') == '1' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="0"
                            {{ old('status', $record->status === 'Aktif' ? '1' : '0') == '0' ? 'selected' : '' }}>
                            Nonaktif
                        </option>

                    </select>

                    @error('status')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Ditetapkan Oleh</label>

                    <select name="iduser" class="form-control" required>

                        <option value="">-- Pilih User --</option>

                        @foreach($userOptions as $user)
                            <option value="{{ $user->iduser }}"
                                {{ old('iduser', $record->iduser) == $user->iduser ? 'selected' : '' }}>
                                {{ $user->username }}
                            </option>
                        @endforeach

                    </select>

                    @error('iduser')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="modal-actions">

                    <button type="button" class="btn-batal"
                        onclick="closeEditModal('margin', '{{ $record->idmargin_penjualan }}')">
                        Batal
                    </button>

                    <button type="submit" class="btn-simpan">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>

@endforeach

@endif


<!-- ==========================================
     JAVASCRIPT
========================================== -->

<script>

    // MODAL TAMBAH

    function openCreateModal() {



        @if($hasCrud && $isBarang)
            document.getElementById('modalCreateBarang').style.display = 'flex';

        @elseif($isRole)
            document.getElementById('modalCreateRole').style.display = 'flex';

        @elseif($isUser)
            document.getElementById('modalCreateUser').style.display = 'flex';

        @elseif($isSatuan)
            document.getElementById('modalCreateSatuan').style.display = 'flex';

        @elseif($isVendor)
            document.getElementById('modalCreateVendor').style.display = 'flex';

        @elseif($isMargin)
            document.getElementById('modalCreateMargin').style.display = 'flex';

        @endif

    }


    // MENUTUP MODAL

    function closeModal(id) {
        document.getElementById(id).style.display = 'none';
    }


    // MODAL UBAH

    function openEditModal(type, id) {

        const modalId = 'modalEdit' +
            type.charAt(0).toUpperCase() +
            type.slice(1) +
            id;

        const modal = document.getElementById(modalId);

        if (modal) {
            modal.style.display = 'flex';
        }

    }


    function closeEditModal(type, id) {

        const modalId = 'modalEdit' +
            type.charAt(0).toUpperCase() +
            type.slice(1) +
            id;

        const modal = document.getElementById(modalId);

        if (modal) {
            modal.style.display = 'none';
        }

    }


    // BUKA KEMBALI MODAL JIKA VALIDASI GAGAL

    document.addEventListener('DOMContentLoaded', function() {

        @if($errors->any())

            @if(old('form_type') === 'barang_create')
                openCreateModal();

            @elseif(old('form_type') === 'barang_update')
                openEditModal('barang', @json(old('modal_id')));

            @elseif(old('form_type') === 'role_create')
                openCreateModal();

            @elseif(old('form_type') === 'role_update')
                openEditModal('role', @json(old('modal_id')));

            @elseif(old('form_type') === 'user_create')
                openCreateModal();

            @elseif(old('form_type') === 'user_update')
                openEditModal('user', @json(old('modal_id')));

            @elseif(old('form_type') === 'satuan_create')
                openCreateModal();

            @elseif(old('form_type') === 'satuan_update')
                openEditModal('satuan', @json(old('modal_id')));

            @elseif(old('form_type') === 'vendor_create')
                openCreateModal();

            @elseif(old('form_type') === 'vendor_update')
                openEditModal('vendor', @json(old('modal_id')));

            @elseif(old('form_type') === 'margin_create')
                openCreateModal();

            @elseif(old('form_type') === 'margin_update')
                openEditModal('margin', @json(old('modal_id')));

            @endif

        @endif

    });

</script>

</body>
</html>
