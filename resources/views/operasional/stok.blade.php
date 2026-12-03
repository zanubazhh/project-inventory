
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Barang | Blush & Bloom</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f8f5f1;
            font-family: Arial, sans-serif;
            color: #292522;
        }

        .stok-page {
            padding: 28px;
            max-width: 1500px;
            margin: auto;
        }

        h1, h2, h3 {
            font-family: Georgia, serif;
            font-weight: normal;
            margin: 0;
        }

        h1 { font-size: 32px; }
        h2 { font-size: 25px; }

        .eyebrow {
            text-transform: uppercase;
            letter-spacing: 3px;
            color: #9a7472;
            font-size: 11px;
            margin-bottom: 10px;
        }

        .muted {
            color: #887e78;
            font-size: 13px;
            line-height: 1.6;
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading .muted {
            margin-top: 10px;
        }

        /* ===========================
           HALAMAN PILIHAN UTAMA
        =========================== */

        .menu-wrapper {
            background: white;
            border: 1px solid #eee6df;
            border-radius: 16px;
            padding: 30px;
            min-height: 450px;
        }

        .menu-title {
            margin-bottom: 30px;
        }

        .menu-title h2 {
            margin-bottom: 10px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
        }


    .menu-card {
    background-image: url('/images/bg-dashboard.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

    border: 1px solid #eee1dd;
    border-radius: 16px;
    padding: 40px 25px;
    text-align: center;
    cursor: pointer;
    transition: 0.2s ease;
    color: inherit;
    font-family: inherit;
    width: 100%;
}


        .menu-icon {
            width: 75px;
            height: 75px;
            background: #fce9f1;
            border-radius: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 22px;
            color: #d95791;
        }

        .menu-icon svg {
            width: 36px;
            height: 36px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .menu-card h3 {
            font-size: 23px;
            margin-bottom: 12px;
        }

        .menu-card p {
            font-size: 13px;
            color: #887e78;
            line-height: 1.7;
            margin: 0;
        }

        .menu-action {
            display: inline-block;
            margin-top: 24px;
            padding: 11px 22px;
            border-radius: 9px;
            background: #d95791;
            color: white;
            font-size: 12px;
            font-weight: bold;
        }

        /* ===========================
           HALAMAN DETAIL
        =========================== */

        .halaman-detail {
            display: none;
        }

        .halaman-detail.active {
            display: block;
        }

        .back-button {
            background: white;
            border: 1px solid #e9d8df;
            border-radius: 9px;
            padding: 11px 17px;
            color: #b83270;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            margin-bottom: 25px;
        }

        .back-button:hover {
            background: #fce9f1;
        }

        /* ===========================
           KATALOG STOK
        =========================== */

        .catalog, .history {
            background: white;
            border: 1px solid #eee6df;
            border-radius: 16px;
            padding: 22px;
        }

        .section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 22px;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .product {
            background: white;
            border: 1px solid #eee7e0;
            border-radius: 12px;
            overflow: hidden;
        }

        .product-image, .no-image {
            width: 100%;
            height: 220px;
            display: block;
            object-fit: cover;
            background: #f3eeea;
        }

        .no-image {
            display: flex;
            align-items: center;
            justify-content: center;
            color: #a19791;
            font-size: 13px;
        }

        .product-body {
            padding: 15px;
        }

        .product-name {
            font-size: 15px;
            font-weight: bold;
            min-height: 36px;
            margin: 0 0 15px;
            line-height: 1.4;
        }

        .product-detail {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 12px;
            font-size: 13px;
        }

        .detail-label {
            color: #887e78;
        }

        .detail-value {
            font-weight: bold;
            color: #49323d;
            text-align: right;
        }

        .stock-number {
            color: #65423f;
            font-size: 18px;
            font-weight: bold;
            text-align: right;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            border-top: 1px solid #eee9e4;
            padding-top: 15px;
            margin-top: 15px;
            font-size: 13px;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-aman {
            background: #e9f7ef;
            color: #298455;
        }

        .status-menipis {
            background: #fff3df;
            color: #b87921;
        }

        .status-habis {
            background: #fce9f1;
            color: #c3447e;
        }

        .status-default {
            background: #f2eeee;
            color: #705d65;
        }

        /* ===========================
           TABEL RIWAYAT
        =========================== */

        .history-header {
            margin-bottom: 22px;
        }

        .history-header .muted {
            margin-top: 10px;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #f3dce6;
            border-radius: 12px;
        }

        table {
            width: 100%;
            min-width: 700px;
            border-collapse: collapse;
            font-size: 13px;
        }

        thead {
            background: #fff3f7;
        }

        th {
            padding: 15px 12px;
            color: #81566b;
            text-align: left;
            white-space: nowrap;
        }

        td {
            padding: 14px 12px;
            border-top: 1px solid #f3e8ed;
        }

        tbody tr:hover {
            background: #fffafd;
        }

        .number {
            text-align: right;
            white-space: nowrap;
        }

        .empty {
            padding: 35px;
            color: #938783;
            text-align: center;
            font-size: 13px;
            grid-column: 1 / -1;
        }

        /* ===========================
           RESPONSIVE
        =========================== */

        @media(max-width: 750px) {
            .products {
                grid-template-columns: repeat(2, minmax(0,1fr));
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 550px) {
            .stok-page {
                padding: 14px;
            }

            .menu-wrapper {
                padding: 18px;
            }

            .catalog, .history {
                padding: 14px;
            }

            .menu-card {
                padding: 30px 15px;
            }

            .products {
                gap: 10px;
            }

            .product-image, .no-image {
                height: 145px;
            }

            .product-body {
                padding: 10px;
            }

            .product-detail {
                flex-wrap: wrap;
            }

            .product-name {
                font-size: 13px;
            }

            .stock-number {
                font-size: 15px;
            }

            .product-footer {
                flex-wrap: wrap;
            }

            h1 { font-size: 27px; }
            h2 { font-size: 22px; }
        }
    </style>
</head>

<body>

<div class="stok-page">

    <!-- =============================
         HALAMAN UTAMA STOK BARANG
    ============================== -->

    <div id="halamanUtama">

        <div class="menu-wrapper">

            <div class="menu-title">
                <h2>About Stok Barang</h2>

                <p class="muted">
                    Pilih informasi yang ingin
                    Anda lihat.
                </p>
            </div>

            <div class="menu-grid">

                <!-- PILIHAN 1: STOK BARANG -->

                <button
                    type="button"
                    class="menu-card"
                    onclick="bukaHalaman('stok')"
                >
                    <div class="menu-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5z"/>
                            <path d="M3 7.5 12 12l9-4.5"/>
                            <path d="M12 12v9"/>
                        </svg>
                    </div>

                    <h3>Lihat Stok Barang</h3>

                    <p>
                        Melihat katalog barang,
                        foto produk, jenis, satuan,
                        jumlah stok dan status persediaan.
                    </p>

                    <span class="menu-action">
                        Lihat Stok Barang
                    </span>
                </button>

                <!-- PILIHAN 2: RIWAYAT STOK -->

                <button
                    type="button"
                    class="menu-card"
                    onclick="bukaHalaman('riwayat')"
                >
                    <div class="menu-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M3 12a9 9 0 1 0 3-6.7"/>
                            <path d="M3 3v5h5"/>
                            <path d="M12 7v5l3 2"/>
                        </svg>
                    </div>

                    <h3>Riwayat Stok Barang</h3>

                    <p>
                        Melihat riwayat barang masuk
                        dan keluar, tanggal transaksi,
                        serta sisa stok barang.
                    </p>

                    <span class="menu-action">
                        Lihat Riwayat
                    </span>
                </button>

            </div>
        </div>
    </div>

    <!-- =============================
         HALAMAN KATALOG STOK
    ============================== -->

    <div id="halamanStok" class="halaman-detail">

        <button
            type="button"
            class="back-button"
            onclick="kembaliKeMenu()"
        >
            ← Kembali
        </button>

        <div class="heading">
            <div class="eyebrow">
                Blush & Bloom
            </div>

            <h1>Stok Barang</h1>

            <p class="muted">
                Informasi jumlah persediaan barang saat ini.
            </p>
        </div>

        <section class="catalog">

            <div class="section-head">
                <h2>Katalog Stok Barang</h2>

                <span class="muted">
                    {{ count($stok) }} Barang
                </span>
            </div>

            <div class="products">

                @forelse($stok as $item)

                    @php
                        $statusText = strtolower(
                            trim($item->keterangan ?? '')
                        );

                        $statusClass = match ($statusText) {
                            'aman' => 'status-aman',
                            'menipis' => 'status-menipis',
                            'habis' => 'status-habis',
                            default => 'status-default',
                        };

                        $gambar = data_get($item, 'gambar');
                    @endphp

                    <article class="product">

                        <!-- FOTO BARANG -->

                        @if($gambar)

                            <img
                                class="product-image"
                                src="{{ asset('storage/' . $gambar) }}"
                                alt="{{ $item->nama_barang }}"
                                loading="lazy"
                            >

                        @else

                            <div class="no-image">
                                Belum ada foto
                            </div>

                        @endif

                        <div class="product-body">

                            <p class="product-name">
                                {{ $item->nama_barang }}
                            </p>

                            <div class="product-detail">
                                <span class="detail-label">
                                    Jenis
                                </span>

                                <span class="detail-value">
                                    {{ $item->jenis }}
                                </span>
                            </div>

                            <div class="product-detail">
                                <span class="detail-label">
                                    Satuan
                                </span>

                                <span class="detail-value">
                                    {{ $item->nama_satuan }}
                                </span>
                            </div>

                            <div class="product-detail">
                                <span class="detail-label">
                                    Stok
                                </span>

                                <span class="stock-number">
                                    {{ number_format(
                                        $item->stok,
                                        0, ',', '.'
                                    ) }}
                                    {{ $item->nama_satuan }}
                                </span>
                            </div>

                            <div class="product-footer">

                                <span class="detail-label">
                                    Keterangan
                                </span>

                                <span class="status {{ $statusClass }}">
                                    {{ $item->keterangan }}
                                </span>

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="empty">
                        Belum ada data stok barang.
                    </div>

                @endforelse

            </div>

        </section>
    </div>

    <!-- =============================
         HALAMAN RIWAYAT STOK
    ============================== -->

    <div id="halamanRiwayat" class="halaman-detail">

        <button
            type="button"
            class="back-button"
            onclick="kembaliKeMenu()"
        >
            ← Kembali
        </button>

        <div class="heading">
            <div class="eyebrow">
                Blush & Bloom
            </div>

            <h1>Riwayat Stok Barang</h1>

            <p class="muted">
                Riwayat barang masuk dan keluar
                berdasarkan kartu stok.
            </p>
        </div>

        <section class="history">

            <div class="history-header">
                <h2>Riwayat Stok Barang</h2>

                <p class="muted">
                    Daftar pergerakan persediaan barang.
                </p>
            </div>

            <div class="table-container">

                <table>

                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Barang</th>
                            <th>Jenis Transaksi</th>
                            <th class="number">Masuk</th>
                            <th class="number">Keluar</th>
                            <th class="number">Sisa Stok</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($riwayatStok as $item)

                            <tr>

                                <td>
                                    {{ \Carbon\Carbon::parse(
                                        $item->created_at
                                    )->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    {{ $item->nama_barang }}
                                </td>

                                <td>
                                    @switch($item->jenis_transaksi)

                                        @case('P')
                                            Penerimaan
                                            @break

                                        @case('J')
                                            Penjualan
                                            @break

                                        @case('R')
                                            Retur
                                            @break

                                        @default
                                            -
                                    @endswitch
                                </td>

                                <td class="number">
                                    {{ number_format(
                                        $item->masuk,
                                        0, ',', '.'
                                    ) }}
                                </td>

                                <td class="number">
                                    {{ number_format(
                                        $item->keluar,
                                        0, ',', '.'
                                    ) }}
                                </td>

                                <td class="number">
                                    {{ number_format(
                                        $item->stock,
                                        0, ',', '.'
                                    ) }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="empty">
                                    Belum ada riwayat pergerakan stok.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    </div>

</div>

<!-- =============================
     JAVASCRIPT NAVIGASI
============================= -->

<script>
    function bukaHalaman(halaman) {

        document.getElementById(
            'halamanUtama'
        ).style.display = 'none';

        document.getElementById(
            'halamanStok'
        ).classList.remove('active');

        document.getElementById(
            'halamanRiwayat'
        ).classList.remove('active');

        if (halaman === 'stok') {
            document.getElementById(
                'halamanStok'
            ).classList.add('active');
        }

        if (halaman === 'riwayat') {
            document.getElementById(
                'halamanRiwayat'
            ).classList.add('active');
        }

        window.scrollTo(0, 0);
    }

    function kembaliKeMenu() {

        document.getElementById(
            'halamanStok'
        ).classList.remove('active');

        document.getElementById(
            'halamanRiwayat'
        ).classList.remove('active');

        document.getElementById(
            'halamanUtama'
        ).style.display = 'block';

        window.scrollTo(0, 0);
    }
</script>

</body>
</html>
