
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Penjualan | Blush & Bloom</title>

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

        .kasir {
            padding: 28px;
            max-width: 1500px;
            margin: auto;
        }

        /* HEADER OUR COLLECTION */

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }

        .collection-banner {
            position: relative;
            background-image:
                linear-gradient(
                    rgba(255,255,255,0.30),
                    rgba(255,255,255,0.30)
                ),
                url('/images/bg-2.jpg');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border-radius: 18px;
            padding: 28px;
            min-height: 180px;

            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
        }

        .eyebrow {
            text-transform: uppercase;
            letter-spacing: 3px;
            color: #9a7472;
            font-size: 11px;
            margin-bottom: 8px;
        }

        h1, h2 {
            font-family: Georgia, serif;
            font-weight: normal;
            margin: 0;
        }

        h1 {
            font-size: 36px;
        }

        h2 {
            font-size: 25px;
        }

        .muted {
            color: #887e78;
            font-size: 13px;
            line-height: 1.5;
        }

        button {
            font: inherit;
            cursor: pointer;
        }

        button:disabled {
            cursor: not-allowed;
            opacity: .45;
        }

        .btn-primary {
            background: #41302e;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 13px 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-primary:hover:not(:disabled) {
            background: #624844;
        }

        /* LAYOUT */

        .layout {
            display: grid;
            grid-template-columns: minmax(0,1fr) 360px;
            gap: 24px;
            align-items: start;
        }

        .catalog,
        .cart {
            background: #fff;
            border: 1px solid #eee6df;
            border-radius: 16px;
            padding: 22px;
        }

        /* BACKGROUND KERANJANG */

        .cart {
            background:
                linear-gradient(
                    rgba(255,255,255,0.50),
                    rgba(255,255,255,0.50)
                ),
                url('/images/bg-keranjang.jpg');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
        }

        /* KATALOG PRODUK */

        .products {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 18px;
        }

        .product {
            border: 1px solid #eee7e0;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
        }

        .product-image {
            width: 100%;
            height: 230px;
            object-fit: cover;
            background: #f3eeea;
            display: block;
        }

        .no-image {
            height: 180px;
            background: #f3eeea;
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
            margin: 0 0 8px;
            font-size: 15px;
            font-weight: bold;
        }

        .price {
            font-size: 17px;
            font-weight: bold;
            margin: 12px 0;
            color: #65423f;
        }

        .product-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .qty {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .qty button {
            width: 31px;
            height: 31px;
            background: #f3edeb;
            color: #4d3936;
            border: 1px solid #e5d8d4;
            border-radius: 7px;
            font-size: 19px;
        }

        .qty strong {
            min-width: 18px;
            display: inline-block;
            text-align: center;
        }

        /* KERANJANG */

        .transaction-label {
            display: inline-block;
            background: #ffffff;
            border: 1px solid #e1d7cf;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 14px;
            color: #292522;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .cart-item {
            padding: 15px 0;
            border-bottom: 1px solid #eee9e4;
        }

        .cart-item-top {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: start;
        }

        .cart-item h3 {
            margin: 0 0 5px;
            font-size: 14px;
        }

        .cart-total {
            margin-top: 20px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 8px 0;
            font-size: 13px;
        }

        .grand-total {
            border-top: 1px solid #e5dbd4;
            margin-top: 10px;
            padding-top: 16px;
            font-size: 18px;
            font-weight: bold;
        }

        .checkout {
            width: 100%;
            margin-top: 20px;
        }

        /* INFORMASI MARGIN */

        .margin-info {
            padding: 12px;
            background: #f9f5f2;
            border-radius: 9px;
            margin-bottom: 18px;
        }

        /* NOTIFIKASI */

        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            background: #e9f4eb;
            color: #27633c;
        }

        .alert-error {
            background: #fbe9e7;
            color: #9b3932;
        }

        .empty {
            padding: 24px 10px;
            color: #938783;
            text-align: center;
            font-size: 13px;
        }

        /* RESPONSIVE */

        @media(max-width: 1050px) {
            .layout {
                grid-template-columns: 1fr;
            }

            .products {
                grid-template-columns: repeat(2,minmax(0,1fr));
            }
        }

        @media(max-width: 600px) {
            .kasir {
                padding: 15px;
            }

            .heading {
                flex-direction: column;
                align-items: flex-start;
            }

            .products {
                grid-template-columns: repeat(2,minmax(0,1fr));
                gap: 10px;
            }

            .product-image,
            .no-image {
                height: 130px;
            }

            .product-body {
                padding: 10px;
            }

            .catalog,
            .cart {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="kasir">

    {{-- HEADER OUR COLLECTION --}}

    <div class="heading collection-banner">

        <div>
            <div class="eyebrow">
                Blush & Bloom
            </div>

            <h1>Our Collection˚⊱🪷⊰˚</h1>

            <p class="muted">
                Pilih produk, atur jumlah,
                kemudian selesaikan pembayaran.
            </p>
        </div>

        {{-- BUAT TRANSAKSI BARU --}}

        <form method="POST"
              action="{{ route('kasir.buat') }}">

            @csrf

            <button
                type="submit"
                class="btn-primary"
                @disabled($marginAktif->count() !== 1)
            >
                + Transaksi Baru
            </button>

        </form>

    </div>

    {{-- NOTIFIKASI --}}

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    @if($marginAktif->count() !== 1)
        <div class="alert alert-error">
            Harus ada tepat satu margin aktif.
            Hubungi Owner untuk mengatur margin.
        </div>
    @endif

    <div class="layout">

        {{-- KATALOG BARANG --}}

        <section class="catalog">

            <div class="section-head">
                <div></div>
            </div>

            <div class="products">

                @forelse($katalog as $barang)

                    @php
                        $itemKeranjang = $keranjang->firstWhere(
                            'idbarang',
                            $barang->idbarang
                        );

                        $jumlahKeranjang = (int)
                            ($itemKeranjang->jumlah ?? 0);
                    @endphp

                    <article class="product">

                        {{-- GAMBAR PRODUK --}}

                        @if($barang->gambar)

                            <img
                                class="product-image"
                                src="{{ asset('storage/' . $barang->gambar) }}"
                                alt="{{ $barang->nama_barang }}"
                                loading="lazy"
                            >

                        @else

                            <div class="no-image">
                                Belum ada foto
                            </div>

                        @endif

                        <div class="product-body">

                            <p class="product-name">
                                {{ $barang->nama_barang }}
                            </p>

                            <div class="muted">
                                Stok:
                                {{ $barang->stok }}
                                {{ $barang->nama_satuan }}
                            </div>

                            {{-- HARGA PRODUK --}}

                            <div class="price">

                                @if($barang->harga_jual !== null)

                                    Rp {{ number_format(
                                        $barang->harga_jual,
                                        0, ',', '.'
                                    ) }}

                                @else

                                    Harga belum tersedia

                                @endif

                            </div>

                            {{-- TOMBOL JUMLAH --}}

                            <div class="product-bottom">

                                @if($penjualanAktif)

                                    <div class="qty">

                                        {{-- KURANGI BARANG --}}

                                        <form
                                            method="POST"
                                            action="{{ route('kasir.ubah') }}"
                                        >
                                            @csrf

                                            <input
                                                type="hidden"
                                                name="idpenjualan"
                                                value="{{ $penjualanAktif->idpenjualan }}"
                                            >

                                            <input
                                                type="hidden"
                                                name="idbarang"
                                                value="{{ $barang->idbarang }}"
                                            >

                                            <input
                                                type="hidden"
                                                name="perubahan"
                                                value="-1"
                                            >

                                            <button
                                                type="submit"
                                                title="Kurangi"
                                                @disabled($jumlahKeranjang <= 0)
                                            >
                                                −
                                            </button>

                                        </form>

                                        <strong>
                                            {{ $jumlahKeranjang }}
                                        </strong>

                                        {{-- TAMBAH BARANG --}}

                                        <form
                                            method="POST"
                                            action="{{ route('kasir.ubah') }}"
                                        >
                                            @csrf

                                            <input
                                                type="hidden"
                                                name="idpenjualan"
                                                value="{{ $penjualanAktif->idpenjualan }}"
                                            >

                                            <input
                                                type="hidden"
                                                name="idbarang"
                                                value="{{ $barang->idbarang }}"
                                            >

                                            <input
                                                type="hidden"
                                                name="perubahan"
                                                value="1"
                                            >

                                            <button
                                                type="submit"
                                                title="Tambah"
                                                @disabled(
                                                    $barang->stok <= $jumlahKeranjang
                                                    || $barang->harga_jual === null
                                                )
                                            >
                                                +
                                            </button>

                                        </form>

                                    </div>

                                @else

                                    <span class="muted">
                                        Buat transaksi dahulu
                                    </span>

                                @endif

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="empty">
                        Belum ada produk jual aktif.
                    </div>

                @endforelse

            </div>

        </section>

        {{-- ================================
             KERANJANG PENJUALAN
        ================================= --}}

        <aside class="cart">

            <div class="section-head">
                <h2>Keranjang🛒𖦹˖°.</h2>
            </div>

            {{-- LABEL TRANSAKSI TANPA DROPDOWN --}}

            @if($penjualanAktif)

                <div class="transaction-label">
                    Transaksi Penjualan
                </div>

            @endif

            {{-- DETAIL TRANSAKSI --}}

            @if($penjualanAktif)

                {{-- INFORMASI MARGIN --}}

                <div class="margin-info">

                    <div class="muted">
                        Margin transaksi
                    </div>

                    <strong>
                        {{ $marginUntukHarga?->persen ?? '-' }}%
                    </strong>

                    <div class="muted">
                        Harga jual sudah termasuk margin.
                        PPN dihitung terpisah.
                    </div>

                </div>

                {{-- DAFTAR BARANG DI KERANJANG --}}

                @forelse($keranjang as $item)

                    <div class="cart-item">

                        <div class="cart-item-top">

                            <div>

                                <h3>
                                    {{ $item->nama }}
                                </h3>

                                <div class="muted">

                                    {{ $item->jumlah }} ×

                                    Rp {{ number_format(
                                        $item->harga_satuan,
                                        0, ',', '.'
                                    ) }}

                                </div>

                            </div>

                            <strong>

                                Rp {{ number_format(
                                    $item->subtotal,
                                    0, ',', '.'
                                ) }}

                            </strong>

                        </div>

                    </div>

                @empty

                    <div class="empty">
                        Keranjang masih kosong.
                        Pilih barang dari katalog.
                    </div>

                @endforelse

                {{-- TOTAL PEMBAYARAN --}}

                <div class="cart-total">

                    <div class="total-row">

                        <span>Subtotal</span>

                        <strong>
                            Rp {{ number_format(
                                $penjualanAktif->subtotal_nilai,
                                0, ',', '.'
                            ) }}
                        </strong>

                    </div>

                    <div class="total-row">

                        <span>PPN 11%</span>

                        <strong>
                            Rp {{ number_format(
                                $penjualanAktif->ppn,
                                0, ',', '.'
                            ) }}
                        </strong>

                    </div>

                    <div class="total-row grand-total">

                        <span>Total Bayar</span>

                        <span>
                            Rp {{ number_format(
                                $penjualanAktif->total_nilai,
                                0, ',', '.'
                            ) }}
                        </span>

                    </div>

                </div>

                {{-- SELESAIKAN PEMBAYARAN --}}

                <form
                    method="POST"
                    action="{{ route(
                        'kasir.checkout',
                        $penjualanAktif->idpenjualan
                    ) }}"
                    onsubmit="return confirm(
                        'Yakin pembayaran sudah diterima dan transaksi ingin diselesaikan?'
                    )"
                >
                    @csrf

                    <button
                        class="btn-primary checkout"
                        type="submit"
                        @disabled($keranjang->isEmpty())
                    >
                        Selesaikan Pembayaran
                    </button>

                </form>

            @else

                <div class="empty">
                    Belum ada transaksi aktif.
                    Klik tombol Transaksi Baru.
                </div>

            @endif

        </aside>

    </div>

</div>

</body>
</html>
