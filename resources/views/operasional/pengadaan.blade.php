
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengadaan Barang | Blush & Bloom</title>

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

        .pengadaan {
            padding: 28px;
            max-width: 1500px;
            margin: auto;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }

        h1, h2 {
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
            margin-bottom: 8px;
        }

        .muted {
            color: #887e78;
            font-size: 13px;
            line-height: 1.5;
        }

        button, input, select {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        button:disabled {
            cursor: not-allowed;
            opacity: .45;
        }

        .btn {
            background: #d95791;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 12px 18px;
            font-size: 13px;
            font-weight: bold;
        }

        .btn:hover {
            background: #b83270;
        }

        .vendor-form {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .vendor-select {
            min-width: 190px;
            padding: 11px;
            border: 1px solid #e1d7cf;
            border-radius: 8px;
            background: white;
        }

        .layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 350px;
            gap: 22px;
            align-items: start;
        }

        .catalog, .cart {
            background: white;
            border: 1px solid #eee6df;
            border-radius: 16px;
            padding: 22px;
        }


/* BACKGROUND KERANJANG PENGADAAN */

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

/* Ringkasan harga tetap mudah dibaca */

        .cart .summary {
         background: rgba(255, 240, 246, 0.95);
         border-radius: 10px;
           }

/* Teks tetap terlihat jelas */

.cart .muted {
    color: #887e78;
}

.cart .transaction-select {
    background: #ffffff;
}


        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .product {
            border: 1px solid #eee7e0;
            border-radius: 12px;
            overflow: hidden;
            background: white;
        }

        .product-image, .no-image {
            display: block;
            width: 100%;
            height: 220px;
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
            margin: 0 0 10px;
            font-size: 15px;
            font-weight: bold;
            min-height: 36px;
        }

        .product-price {
            color: #65423f;
            font-size: 18px;
            font-weight: bold;
            margin: 12px 0;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 12px 0;
        }

        .quantity-control button {
            width: 36px;
            height: 36px;
            background: #f3edeb;
            color: #4d3936;
            border: 1px solid #e5d8d4;
            border-radius: 8px;
            font-size: 20px;
        }

        .quantity-control button:hover {
            background: #fce5ef;
        }

        .quantity-control input {
            width: 45px;
            border: none;
            background: transparent;
            text-align: center;
            font-weight: bold;
            font-size: 15px;
            outline: none;
            padding: 5px 0;
        }

        .add-button {
            width: 100%;
            margin-top: 8px;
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

        .transaction-select {
            width: 100%;
            padding: 11px;
            border: 1px solid #e1d7cf;
            border-radius: 8px;
            background: white;
            margin-bottom: 15px;
        }

        .summary {
            background: #fff0f6;
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 8px 0;
            font-size: 13px;
        }

        .grand-total {
            border-top: 1px solid #e5cbd7;
            margin-top: 10px;
            padding-top: 15px;
            font-size: 18px;
            font-weight: bold;
            color: #b83270;
        }

        .empty {
            padding: 25px 10px;
            color: #938783;
            text-align: center;
            font-size: 13px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .success {
            background: #e9f4eb;
            color: #27633c;
        }

        .error {
            background: #fbe9e7;
            color: #9b3932;
        }

        @media(max-width: 1100px) {
            .layout {
                grid-template-columns: 1fr;
            }

            .products {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media(max-width: 750px) {
            .products {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 550px) {
            .pengadaan {
                padding: 14px;
            }

            .heading {
                flex-direction: column;
                align-items: stretch;
            }

            .vendor-form {
                flex-direction: column;
                align-items: stretch;
            }

            .vendor-select {
                width: 100%;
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

            .product-name {
                font-size: 13px;
            }

            .product-price {
                font-size: 15px;
            }
        }
    </style>
</head>

<body>

<div class="pengadaan">

    {{-- NOTIFIKASI --}}

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            {{ $errors->first() }}
        </div>
    @endif

        {{-- PILIH VENDOR DAN BUAT TRANSAKSI --}}

        <div class="vendor-form">

            <form method="GET"
                  action="{{ route('pengadaan.index') }}"
                  style="flex: 1;">

                <select name="vendor_idvendor"
                        class="vendor-select"
                        onchange="this.form.submit()">

                    <option value="">Pilih Vendor</option>

                    @foreach($vendors as $vendor)
                        <option
                            value="{{ $vendor->idvendor }}"
                            @selected($vendorDipilihId == $vendor->idvendor)
                        >
                            {{ $vendor->nama_vendor }}
                        </option>
                    @endforeach

                </select>
            </form>

            <form method="POST"
                  action="{{ route('operasional.pengadaan.baru') }}">

                @csrf

                <input type="hidden"
                       name="vendor_idvendor"
                       value="{{ $vendorDipilihId ?? '' }}">

                <button type="submit"
                        class="btn"
                        @disabled(!$vendorDipilihId)>
                    + Buat Pengadaan
                </button>

            </form>

        </div>
    </div>

    {{-- LAYOUT --}}

    <div class="layout">

        {{-- KATALOG BARANG --}}

        <section class="catalog">


            <div class="products">

                @forelse($barangs as $barang)

                    <article class="product">

                        {{-- FOTO BARANG MASTER --}}

                        @if($barang->gambar)

                            <img
                                class="product-image"
                                src="{{ asset('storage/' . $barang->gambar) }}"
                                alt="{{ $barang->nama }}"
                                loading="lazy"
                            >

                        @else

                            <div class="no-image">
                                Belum ada foto
                            </div>

                        @endif

                        <div class="product-body">

                            <p class="product-name">
                                {{ $barang->nama }}
                            </p>

                            {{-- HARGA MASTER BARANG --}}

                            <div class="product-price">
                                Rp {{ number_format(
                                    $barang->harga,
                                    0, ',', '.'
                                ) }}
                            </div>

                            {{-- FORM TAMBAH BARANG --}}

                            @if($pengadaanAktif)

                                <form method="POST"
                                      action="{{ route('operasional.pengadaan.item') }}">

                                    @csrf

                                    <input type="hidden"
                                           name="idpengadaan"
                                           value="{{ $pengadaanAktif->idpengadaan }}">

                                    <input type="hidden"
                                           name="idbarang"
                                           value="{{ $barang->idbarang }}">

                                    <div class="quantity-control">

                                        <button type="button"
                                                onclick="ubahJumlah(this, -1)">
                                            −
                                        </button>

                                        <input
                                            type="number"
                                            name="jumlah"
                                            value="1"
                                            min="1"
                                            step="1"
                                            required
                                        >

                                        <button type="button"
                                                onclick="ubahJumlah(this, 1)">
                                            +
                                        </button>

                                    </div>

                                    <button type="submit"
                                            class="btn add-button">
                                        + Tambahkan
                                    </button>

                                </form>

                            @else

                                <p class="muted">
                                    Buat transaksi terlebih dahulu
                                    untuk menambahkan barang.
                                </p>

                            @endif

                        </div>
                    </article>

                @empty

                    <div class="empty">

                        @if($vendorDipilihId)
                            Vendor ini belum memiliki barang terdaftar.
                        @else
                            Pilih vendor untuk melihat katalog barang.
                        @endif

                    </div>

                @endforelse

            </div>
        </section>

        {{-- KERANJANG --}}

        <aside class="cart">

            <div class="section-head">
                <h2>Keranjang🛒𖦹˖°.</h2>
            </div>

            {{-- DETAIL KERANJANG --}}

            @if($pengadaanAktif)

                <div class="muted">
                    Vendor:
                    <strong>
                        {{ $pengadaanAktif->nama_vendor }}
                    </strong>
                </div>

                @forelse($detailPengadaans as $item)

                    <div class="cart-item">

                        <div class="cart-item-top">

                            <div>
                                <h3>{{ $item->nama }}</h3>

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
                                    $item->sub_total,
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

                {{-- RINGKASAN PENGADAAN DENGAN PPN 11% --}}

                <div class="summary">

                    <div class="total-row">
                        <span>Subtotal</span>

                        <strong>
                            Rp {{ number_format(
                                $pengadaanAktif->subtotal_nilai,
                                0, ',', '.'
                            ) }}
                        </strong>
                    </div>

                    <div class="total-row">
                        <span>PPN (11%)</span>

                        <strong>
                            Rp {{ number_format(
                                $pengadaanAktif->ppn,
                                0, ',', '.'
                            ) }}
                        </strong>
                    </div>

                    <div class="total-row grand-total">
                        <span>Total Pengadaan</span>

                        <strong>
                            Rp {{ number_format(
                                $pengadaanAktif->total_nilai,
                                0, ',', '.'
                            ) }}
                        </strong>
                    </div>

                </div>

            @else

                <div class="empty">

                    @if($vendorDipilihId)
                        Belum ada transaksi untuk vendor ini.
                        Klik Buat Pengadaan untuk memulai.
                    @else
                        Pilih vendor untuk memulai pengadaan.
                    @endif

                </div>

            @endif

        </aside>

    </div>

</div>

{{-- JAVASCRIPT PENGATUR JUMLAH --}}

<script>
    function ubahJumlah(button, perubahan) {

        const control = button.closest('.quantity-control');

        const input = control.querySelector(
            'input[name="jumlah"]'
        );

        let jumlah = parseInt(input.value) || 1;

        jumlah += perubahan;

        if (jumlah < 1) {
            jumlah = 1;
        }

        input.value = jumlah;
    }
</script>

</body>
</html>
