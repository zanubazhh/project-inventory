
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operasional Blush & Bloom</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #fff5f8;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h1, h2 {
            color: #b83270;
        }

        .card {
            background: white;
            padding: 24px;
            margin-bottom: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,.06);
        }

        label {
            display: block;
            margin-top: 14px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background: white;
        }

        button {
            background: #d95791;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 6px;
            margin-top: 17px;
            cursor: pointer;
        }

        button:hover {
            background: #b83270;
        }

        .success {
            background: #d8f5e1;
            color: #176b36;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .error {
            background: #ffe1e1;
            color: #a32121;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #b83270;
            text-decoration: none;
        }

        .subtitle {
            color: #777;
            line-height: 1.6;
        }

        .btn-selesai {
            background: #26965b;
        }

        .btn-selesai:hover {
            background: #187342;
        }

        .stock-info {
            margin-top: 15px;
            padding: 14px;
            background: #fff0f6;
            border-radius: 8px;
            display: none;
        }

        .stock-info strong {
            color: #b83270;
        }

        .stock-aman {
            color: #198754 !important;
            font-weight: bold;
        }

        .stock-menipis {
            color: #d18b00 !important;
            font-weight: bold;
        }

        .stock-habis {
            color: #dc3545 !important;
            font-weight: bold;
        }

        .section-divider {
            margin-top: 25px;
            border: 0;
            border-top: 1px solid #eee;
        }

        .table-wrapper {
            overflow-x: auto;
            margin-top: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #fff0f6;
            color: #b83270;
        }

        .summary {
            background: #fff0f6;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }

        .summary p {
            display: flex;
            justify-content: space-between;
            gap: 15px;
        }

        .total {
            color: #b83270;
            font-size: 23px;
        }

        .empty-cart {
            background: #fafafa;
            padding: 20px;
            border-radius: 8px;
            color: #777;
            text-align: center;
        }

        .btn-full {
            width: 100%;
        }

        @media(max-width: 600px) {
            body {
                padding: 12px;
            }

            .card {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    {{-- IDENTIFIKASI ROLE USER --}}
    @php
        $role = strtolower(trim(
            \App\Models\Role::find(auth()->user()->idrole)?->nama_role ?? ''
        ));
    @endphp

    <a href="{{ route('dashboard') }}" class="back">
        ← Kembali ke Dashboard
    </a>

    <h1>Operasional Blush & Bloom</h1>

    <p class="subtitle">
        Pengelolaan transaksi penjualan dan pengadaan barang.
    </p>


    {{-- PESAN BERHASIL --}}
    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif


    {{-- PESAN ERROR --}}
    @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif


    {{-- PESAN VALIDASI --}}
    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif



    {{-- ========================================= --}}
    {{-- 1. TRANSAKSI PENJUALAN --}}
    {{-- ========================================= --}}

    @if(in_array($role, ['kasir', 'owner']))

        <div class="card">

            <h2>Penjualan</h2>

            <p class="subtitle">
                Pilih barang dan masukkan ke keranjang belanja pelanggan.
                Harga mengikuti margin penjualan yang tersimpan pada transaksi.
            </p>


            {{-- MEMBUAT TRANSAKSI BARU --}}
            <form action="{{ route('operasional.penjualan.baru') }}"
                  method="POST">

                @csrf

                <button type="submit">
                    + Transaksi Baru
                </button>

            </form>


            {{-- MEMILIH TRANSAKSI --}}
            <form action="{{ route('operasional.index') }}"
                  method="GET">

                <label>Transaksi Penjualan</label>

                <select name="idpenjualan"
                        onchange="this.form.submit()"
                        required>

                    <option value="">
                        -- Pilih Transaksi --
                    </option>

                    @foreach($penjualans as $item)

                        <option
                            value="{{ $item->idpenjualan }}"
                            {{ $penjualanAktifId == $item->idpenjualan ? 'selected' : '' }}>

                            Penjualan #{{ $item->idpenjualan }}

                        </option>

                    @endforeach

                </select>

            </form>


            @if($penjualanAktif)


                {{-- ================================= --}}
                {{-- FORM TAMBAH BARANG --}}
                {{-- ================================= --}}

                <hr class="section-divider">

                <h3>Tambah Barang</h3>

                <form
                    action="{{ route('operasional.penjualan.item') }}"
                    method="POST">

                    @csrf

                    <input
                        type="hidden"
                        name="idpenjualan"
                        value="{{ $penjualanAktif->idpenjualan }}">


                    <label>Barang</label>

                    <select
                        name="idbarang"
                        id="pilihBarang"
                        required>

                        <option value="">
                            -- Pilih Barang --
                        </option>

                        @foreach($barangs as $barang)

                            <option
                                value="{{ $barang->idbarang }}"
                                data-stok="{{ $barang->stok }}"
                                data-status="{{ $barang->keterangan }}"
                                {{ $barang->stok <= 0 ? 'disabled' : '' }}>

                                {{ $barang->nama }}
                                | Modal: Rp {{ number_format($barang->harga, 0, ',', '.') }}
                                | Stok: {{ $barang->stok }}
                                | {{ $barang->keterangan }}

                            </option>

                        @endforeach

                    </select>


                    {{-- INFORMASI STOK --}}
                    <div class="stock-info" id="informasiStok">

                        <p>
                            Stok tersedia:
                            <strong id="jumlahStok">0</strong>
                        </p>

                        <p>
                            Keterangan:
                            <strong id="statusStok"></strong>
                        </p>

                    </div>


                    <label>Jumlah Barang</label>

                    <input
                        type="number"
                        name="jumlah"
                        id="jumlahPembelian"
                        min="1"
                        placeholder="Masukkan jumlah barang"
                        required>


                    <button type="submit">
                        + Tambahkan ke Keranjang
                    </button>

                </form>



                {{-- ================================= --}}
                {{-- KERANJANG BELANJA --}}
                {{-- ================================= --}}

                <hr class="section-divider">

                <h3>Keranjang Belanja</h3>

                <p class="subtitle">
                    Daftar barang dalam Penjualan
                    #{{ $penjualanAktif->idpenjualan }}
                </p>


                @if($detailPenjualans->isEmpty())

                    <div class="empty-cart">
                        Keranjang masih kosong.
                        Silakan tambahkan barang terlebih dahulu.
                    </div>

                @else

                    <div class="table-wrapper">

                        <table>

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Barang</th>
                                    <th>Harga Jual</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($detailPenjualans as $index => $detail)

                                    <tr>

                                        <td>
                                            {{ $index + 1 }}
                                        </td>

                                        <td>
                                            {{ $detail->nama }}
                                        </td>

                                        <td>
                                            Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                                        </td>

                                        <td>
                                            {{ $detail->jumlah }}
                                        </td>

                                        <td>
                                            Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @endif



                {{-- ================================= --}}
                {{-- RINGKASAN PEMBAYARAN --}}
                {{-- ================================= --}}

                <div class="summary">

                    <h3>Ringkasan Pembayaran</h3>

                    <p>
                        <span>Subtotal</span>

                        <strong>
                            Rp {{ number_format($penjualanAktif->subtotal_nilai, 0, ',', '.') }}
                        </strong>
                    </p>

                    <p>
                        <span>PPN (11%)</span>

                        <strong>
                            Rp {{ number_format($penjualanAktif->ppn, 0, ',', '.') }}
                        </strong>
                    </p>

                    <hr>

                    <p class="total">
                        <strong>Total Pembayaran</strong>

                        <strong>
                            Rp {{ number_format($penjualanAktif->total_nilai, 0, ',', '.') }}
                        </strong>
                    </p>

                </div>



                {{-- ================================= --}}
                {{-- SELESAIKAN TRANSAKSI --}}
                {{-- ================================= --}}

                @if($detailPenjualans->isNotEmpty())

                    <form
                        action="{{ route('operasional.penjualan.selesai', $penjualanAktif->idpenjualan) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menyelesaikan transaksi ini?')">

                        @csrf

                        <button type="submit"
                                class="btn-selesai btn-full">

                            Selesaikan Pembayaran

                        </button>

                    </form>

                @endif


            @else

                <hr class="section-divider">

                <div class="empty-cart">
                    Belum ada transaksi aktif.
                    Klik tombol Transaksi Baru untuk memulai.
                </div>

            @endif

        </div>

    @endif



    {{-- ========================================= --}}
    {{-- 2. PENGADAAN BARANG --}}
    {{-- ========================================= --}}

    @if($role === 'super admin')

        <div class="card">

            <h2>Pengadaan Barang</h2>

            <p class="subtitle">
                Masukkan barang yang dibeli dari vendor ke dalam transaksi pengadaan.
            </p>


     {{-- FORM MEMBUAT TRANSAKSI PENGADAAN BARU --}}

     <hr class="section-divider">

     <h3>Tambah Barang ke Pengadaan</h3>

    <hr class="section-divider">

    <h3>Buat Transaksi Pengadaan Baru</h3>

     <form action="{{ route('operasional.pengadaan.baru') }}"
      method="POST">

    @csrf

    <label>Pilih Vendor</label>

    <select name="vendor_idvendor" required>
        <option value="">-- Pilih Vendor --</option>

        @foreach($vendors as $vendor)
            <option value="{{ $vendor->idvendor }}">
                {{ $vendor->nama_vendor }}
            </option>
        @endforeach
    </select>

        <button type="submit">
        + Buat Transaksi Pengadaan
         </button>

        </form>

        <hr class="section-divider">

           <h3>Tambah Barang ke Pengadaan</h3>


            <form
                action="{{ route('operasional.pengadaan.item') }}"
                method="POST">

                @csrf


                <label>Transaksi Pengadaan</label>

                <select name="idpengadaan" required>

                    <option value="">
                        -- Pilih Pengadaan --
                    </option>

                    @foreach($pengadaans as $item)

                        <option value="{{ $item->idpengadaan }}">
                            Pengadaan #{{ $item->idpengadaan }}
                        </option>

                    @endforeach

                </select>


                <label>Barang</label>

                <select name="idbarang" required>

                    <option value="">
                        -- Pilih Barang --
                    </option>

                    @foreach($barangs as $barang)

                        <option value="{{ $barang->idbarang }}">
                            {{ $barang->nama }}
                        </option>

                    @endforeach

                </select>


                <label>Harga Pembelian (Rp)</label>

                <input
                    type="number"
                    name="harga"
                    min="0"
                    placeholder="Masukkan harga pembelian"
                    required>


                <label>Jumlah Barang</label>

                <input
                    type="number"
                    name="jumlah"
                    min="1"
                    placeholder="Masukkan jumlah barang"
                    required>


                <button type="submit">
                    Tambah Barang Pengadaan
                </button>

            </form>

        </div>

    @endif

</div>


<hr class="section-divider">

<h3>Keranjang Pengadaan</h3>

@if($pengadaanAktif)

    <p class="subtitle">
        Pengadaan #{{ $pengadaanAktif->idpengadaan }}
        | Vendor: {{ $pengadaanAktif->nama_vendor }}
    </p>

    @if($detailPengadaans->isEmpty())

        <div class="empty-cart">
            Keranjang pengadaan masih kosong.
        </div>

    @else

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Barang</th>
                        <th>Harga Beli</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($detailPengadaans as $index => $detail)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $detail->nama }}</td>
                            <td>
                                Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                            </td>
                            <td>{{ $detail->jumlah }}</td>
                            <td>
                                Rp {{ number_format($detail->sub_total, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @endif

    <div class="summary">
        <h3>Ringkasan Pengadaan</h3>

        <p>
            <span>Subtotal</span>
            <strong>
                Rp {{ number_format($pengadaanAktif->subtotal_nilai, 0, ',', '.') }}
            </strong>
        </p>

        <p>
            <span>PPN</span>
            <strong>
                Rp {{ number_format($pengadaanAktif->ppn, 0, ',', '.') }}
            </strong>
        </p>

        <hr>

        <p class="total">
            <strong>Total Pengadaan</strong>
            <strong>
                Rp {{ number_format($pengadaanAktif->total_nilai, 0, ',', '.') }}
            </strong>
        </p>
    </div>

@else

    <div class="empty-cart">
        Belum ada transaksi pengadaan.
        Silakan buat transaksi baru terlebih dahulu.
    </div>

@endif




{{-- ========================================= --}}
{{-- JAVASCRIPT INFORMASI STOK --}}
{{-- ========================================= --}}

<script>

    const pilihBarang = document.getElementById('pilihBarang');

    if (pilihBarang) {

        pilihBarang.addEventListener('change', function () {

            const option = this.options[this.selectedIndex];

            const informasi = document.getElementById('informasiStok');
            const jumlahStok = document.getElementById('jumlahStok');
            const statusStok = document.getElementById('statusStok');
            const jumlahPembelian = document.getElementById('jumlahPembelian');

            if (!this.value) {

                informasi.style.display = 'none';
                jumlahPembelian.removeAttribute('max');

                return;
            }

            const stok = parseInt(option.dataset.stok);
            const status = option.dataset.status;

            jumlahStok.textContent = stok;
            statusStok.textContent = status;

            jumlahPembelian.max = stok;
            jumlahPembelian.value = '';

            statusStok.className = '';

            if (status === 'Aman') {

                statusStok.classList.add('stock-aman');

            } else if (status === 'Menipis') {

                statusStok.classList.add('stock-menipis');

            } else {

                statusStok.classList.add('stock-habis');

            }

            informasi.style.display = 'block';

        });


        // VALIDASI JUMLAH PEMBELIAN
        const formPenjualan = pilihBarang.closest('form');

        if (formPenjualan) {

            formPenjualan.addEventListener('submit', function (event) {

                const option = pilihBarang.options[pilihBarang.selectedIndex];

                if (!option || !option.value) {
                    return;
                }

                const stok = parseInt(option.dataset.stok);

                const jumlah = parseInt(
                    document.getElementById('jumlahPembelian').value
                );

                if (jumlah > stok) {

                    event.preventDefault();

                    alert('Jumlah pembelian melebihi stok yang tersedia.');

                }

            });

        }

    }

</script>


</body>
</html>
