
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Home - Blush & Bloom</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:wght@600;700;800&display=swap"
        rel="stylesheet"
    >

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f9edf1;
            color: #49323d;
            padding: 25px;
        }

        .container {
            max-width: 1500px;
            min-height: calc(100vh - 50px);
            margin: auto;

            background-image: url('/images/bg-global.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            border-radius: 22px;
            overflow: hidden;

            box-shadow: 0 8px 25px rgba(80, 38, 55, 0.04);
        }

        /* =====================================
           HEADER
        ===================================== */

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 25px 35px;
            border-bottom: 1px solid #f3dce6;
            flex-wrap: nowrap;
            width: 100%;
        }

        .brand {
            font-family: 'Bodoni Moda', Georgia, serif;
            color: #800039;
            font-size: 38px;
            font-weight: 700;
            letter-spacing: -1.5px;
            line-height: 1.2;
            text-decoration: none;
            flex-shrink: 0;

            text-shadow:
                0 0 5px #fff,
                0 0 10px #fff,
                0 0 18px rgb(255, 255, 255),
                0 0 28px rgb(255, 255, 255);
        }

        .header-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 16px;
            margin-left: auto;
            flex-shrink: 0;
        }

        .page-label {
            color: #d95791;
            font-size: 14px;
            font-weight: bold;
        }

        .back-btn {
            text-decoration: none;
            background: #d95791;
            color: white;
            padding: 12px 20px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: bold;
        }

        .back-btn:hover {
            background: #bd4278;
        }

        /* =====================================
           LAYOUT UTAMA
        ===================================== */

        .layout {
            display: grid;
            grid-template-columns: 265px minmax(0, 1fr);
            min-height: 720px;
        }

        /* =====================================
           SIDEBAR KIRI
        ===================================== */

        .sidebar {
            background: #ffffffac;
            border-right: 1px solid #f3dce6;
            padding: 30px 18px;
        }

        .sidebar-title {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 8px;
            padding: 0 12px;
        }

        .sidebar-desc {
            font-size: 13px;
            line-height: 1.6;
            color: #888;
            margin-bottom: 25px;
            padding: 0 12px;
        }

        .menu-title {
            font-size: 11px;
            font-weight: bold;
            color: #b85b83;
            letter-spacing: 1.5px;
            margin: 25px 12px 12px;
            text-transform: uppercase;
        }

        .menu-link {
            display: block;
            width: 100%;
            padding: 15px 16px;
            margin-bottom: 8px;
            border-radius: 12px;
            color: #674657;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .menu-link:hover {
            background: #fbe6ef;
            color: #c3447e;
        }

        .menu-link.active {
            background: #d95791;
            color: #ffffff;
            box-shadow: 0 5px 12px rgba(217, 87, 145, 0.15);
        }

        /* =====================================
           KONTEN KANAN
        ===================================== */

        .content {
            min-width: 0;
            padding: 30px;
            background: #ffffff;
        }

        .content-header {
            margin-bottom: 22px;
        }

        .content-header h1 {
            font-size: 27px;
            margin-bottom: 10px;
            color: #49323d;
        }

        .content-header p {
            font-size: 14px;
            color: #888;
            line-height: 1.6;
        }

        .table-container {
            border: 1px solid #f3dce6;
            border-radius: 16px;
            overflow: hidden;
            background: white;
            min-height: 600px;
        }

        .table-frame {
            width: 100%;
            min-height: 680px;
            border: none;
            display: block;
            background: white;
        }

        /* AREA KASIR LEBIH TINGGI */

        .table-frame.kasir-frame {
            min-height: 1000px;
        }

        /* =====================================
           RESPONSIVE
        ===================================== */

        @media (max-width: 850px) {

            body {
                padding: 12px;
            }

            .header {
                padding: 22px;
            }

            .layout {
                grid-template-columns: 1fr;
            }

            .sidebar {
                border-right: none;
                border-bottom: 1px solid #f3dce6;
                padding: 22px;
            }

            .content {
                padding: 20px;
            }

            .table-frame {
                min-height: 600px;
            }

            .table-frame.kasir-frame {
                min-height: 1200px;
            }
        }

        @media (max-width: 550px) {

            .brand {
                font-size: 22px;
            }

            .header-right {
                flex-wrap: wrap;
            }

            .content-header h1 {
                font-size: 23px;
            }

            .sidebar {
                padding: 18px 12px;
            }

            .content {
                padding: 15px;
            }

            .header {
                flex-wrap: wrap;
            }
        }

    </style>
</head>

<body>

@php
    $user = auth()->user();

    $roleData = \App\Models\Role::find($user->idrole);

    $role = strtolower(trim($roleData->nama_role ?? ''));

    $isSuperAdmin = $role === 'super admin';

    $isKasir = $role === 'kasir';
@endphp


<div class="container">

    <!-- =====================================
         HEADER
    ===================================== -->

    <header class="header">

        <a
            href="{{ route('dashboard') }}"
            class="brand"
        >
            Blush & Bloom 𓇼 ⋆.˚ 𓆉 𓆝 𓆡⋆.˚ 𓇼
        </a>

        <div class="header-right">

            <span class="page-label">
                HOME
            </span>

            <a
                href="{{ route('dashboard') }}"
                class="back-btn"
            >
                Kembali ke Dashboard
            </a>

        </div>

    </header>


    <!-- =====================================
         LAYOUT UTAMA
    ===================================== -->

    <div class="layout">

        <!-- =====================================
             SIDEBAR KIRI
        ===================================== -->

        <aside class="sidebar">

            <div class="sidebar-title">
                About Blush & Bloom
            </div>

            <p class="sidebar-desc">
                Pengelolaan data dan operasional
                Blush & Bloom.
            </p>


            <!-- =====================================
                 MASTER DATA
                 SUPER ADMIN DAN KASIR
            ===================================== -->

            @if($isSuperAdmin || $isKasir)

                <div class="menu-title">
                    Master Data
                </div>


                <!-- DATA BARANG -->

                <a
                    href="{{ route('barang.index') }}"
                    target="masterFrame"
                    class="menu-link active"
                    data-title="Data Barang"
                    data-desc="Informasi dan pengelolaan data barang Blush & Bloom."
                    data-menu="barang"
                >
                    Data Barang
                </a>


                <!-- DATA SATUAN -->

                <a
                    href="{{ route('satuan.index') }}"
                    target="masterFrame"
                    class="menu-link"
                    data-title="Data Satuan"
                    data-desc="Informasi dan pengelolaan satuan barang."
                    data-menu="satuan"
                >
                    Data Satuan
                </a>


                <!-- DATA VENDOR -->

                <a
                    href="{{ route('vendor.index') }}"
                    target="masterFrame"
                    class="menu-link"
                    data-title="Data Vendor"
                    data-desc="Informasi dan pengelolaan pemasok barang."
                    data-menu="vendor"
                >
                    Data Vendor
                </a>


                <!-- DATA ROLE -->

                <a
                    href="{{ route('role.index') }}"
                    target="masterFrame"
                    class="menu-link"
                    data-title="Data Role"
                    data-desc="Informasi hak akses dan peran pengguna."
                    data-menu="role"
                >
                    Data Role
                </a>


                <!-- DATA USER -->

                <a
                    href="{{ route('user.index') }}"
                    target="masterFrame"
                    class="menu-link"
                    data-title="Data User"
                    data-desc="Informasi akun pengguna sistem."
                    data-menu="user"
                >
                    Data User
                </a>


                <!-- MARGIN PENJUALAN -->

                <a
                    href="{{ route('margin.index') }}"
                    target="masterFrame"
                    class="menu-link"
                    data-title="Margin Penjualan"
                    data-desc="Informasi persentase margin keuntungan penjualan."
                    data-menu="margin"
                >
                    Margin Penjualan
                </a>

            @endif


            <!-- =====================================
                 MENU OPERASIONAL
                 SUPER ADMIN DAN KASIR
            ===================================== -->

            @if($isSuperAdmin || $isKasir)

                <div class="menu-title">
                    Operasional
                </div>


                <!-- KASIR PENJUALAN -->

                <a
                    href="{{ route('kasir.index') }}"
                    target="masterFrame"
                    class="menu-link"
                    data-title="Kasir Penjualan"
                    data-desc="Pilih produk, atur jumlah pembelian, hitung pembayaran, dan selesaikan transaksi penjualan."
                    data-menu="kasir"
                >
                    Kasir Penjualan
                </a>

            @endif


            <!-- =====================================
                 MENU KHUSUS SUPER ADMIN
            ===================================== -->

            @if($isSuperAdmin)


                <!-- PENGADAAN BARANG -->

                <a
                    href="{{ route('pengadaan.index') }}"
                    target="masterFrame"
                    class="menu-link"
                    data-title="Pengadaan Barang"
                    data-desc="Mengelola transaksi pembelian barang dari vendor."
                    data-menu="pengadaan"
                >
                    Pengadaan Barang
                </a>


                <!-- PENERIMAAN BARANG -->

                <a
                    href="{{ route('penerimaan.index') }}"
                    target="masterFrame"
                    class="menu-link"
                    data-title="Penerimaan Barang"
                    data-desc="Melihat pengadaan dan menyelesaikan atau membatalkan transaksi penerimaan barang."
                    data-menu="penerimaan"
                >
                    Penerimaan Barang
                </a>


                <!-- RETUR BARANG -->

                <a
                    href="{{ route('retur.index') }}"
                    target="masterFrame"
                    class="menu-link"
                    data-title="Retur Barang"
                    data-desc="Melihat daftar barang pengadaan yang dibatalkan."
                    data-menu="retur"
                >
                    Retur Barang
                </a>

            @endif


            <!-- =====================================
                 STOK BARANG
                 SUPER ADMIN DAN KASIR
            ===================================== -->

            @if($isSuperAdmin || $isKasir)

                <a
                    href="{{ route('stok.index') }}"
                    target="masterFrame"
                    class="menu-link"
                    data-title="Stok Barang"
                    data-desc="Melihat jumlah persediaan dan riwayat pergerakan stok barang."
                    data-menu="stok"
                >
                    Stok Barang
                </a>

            @endif

        </aside>


        <!-- =====================================
             KONTEN SEBELAH KANAN
        ===================================== -->

        <main class="content">

            <div class="content-header">

                <h1 id="contentTitle">
                    Data Barang
                </h1>

                <p id="contentDesc">
                    Informasi dan pengelolaan data barang Blush & Bloom.
                </p>

            </div>


            <!-- IFRAME KONTEN -->

            <div class="table-container">

                <iframe
                    id="masterFrame"
                    name="masterFrame"
                    class="table-frame"
                    src="{{ route('barang.index') }}"
                    title="Konten Home Blush & Bloom"
                ></iframe>

            </div>

        </main>

    </div>

</div>


<!-- =====================================
     JAVASCRIPT MENU
===================================== -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    const menuLinks = document.querySelectorAll('.menu-link');

    const contentTitle = document.getElementById('contentTitle');

    const contentDesc = document.getElementById('contentDesc');

    const contentHeader = document.querySelector('.content-header');

    const masterFrame = document.getElementById('masterFrame');


    menuLinks.forEach(function (link) {

        link.addEventListener('click', function () {

            menuLinks.forEach(function (item) {
                item.classList.remove('active');
            });

            this.classList.add('active');

            const isKasir = this.dataset.menu === 'kasir';

            if (isKasir) {

                // Sembunyikan judul luar pada halaman kasir
                contentHeader.style.display = 'none';

                // Tinggikan iframe kasir
                masterFrame.classList.add('kasir-frame');

            } else {

                // Tampilkan kembali judul
                contentHeader.style.display = '';

                contentTitle.textContent =
                    this.dataset.title || '';

                contentDesc.textContent =
                    this.dataset.desc || '';

                masterFrame.classList.remove('kasir-frame');
            }

        });

    });

});
</script>

</body>
</html>
