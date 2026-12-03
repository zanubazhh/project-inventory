
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard - Blush & Bloom</title>

    <!-- FONT ELEGAN UNTUK JUDUL BESAR -->
    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap"
        rel="stylesheet"
    >

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            min-height: 100%;
        }

        body {
            font-family: 'DM Sans', Arial, sans-serif;
            background: #f3b6c9;
            color: #e70770;
        }

        /* BINGKAI DASHBOARD */
        .dashboard-outer {
            min-height: 100vh;
            padding: 24px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .dashboard {
            width: 100%;
            max-width: 1600px;
            height: calc(100vh - 48px);
            min-height: 580px;

            background-image: url('/images/bg-dashboard.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border-radius: 34px;
            position: relative;
            overflow: hidden;

            display: flex;
            flex-direction: column;
        }

        /* NAVBAR */
        .navbar {
            position: relative;
            z-index: 10;

            display: flex;
            justify-content: flex-end;
            align-items: center;

            gap: 34px;
            padding: 30px 50px;
        }

        .nav-link {
            font-family: 'DM Sans', Arial, sans-serif;
            font-size: 15px;
            font-weight: 700;

            color: #2d2026;
            text-decoration: none;
            transition: color 0.2s;
        }

        .nav-link:hover {
            color: #d95791;
        }

        .logout-form {
            margin: 0;
        }

        .logout-btn {
            padding: 13px 30px;

            background: #d95791;
            border: none;
            border-radius: 30px;

            font-family: 'DM Sans', Arial, sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: white;

            cursor: pointer;
            transition: background 0.2s;
        }

        .logout-btn:hover {
            background: #bd4278;
        }

        /* AREA UTAMA */
        .hero {
            position: relative;
            flex: 1;
            min-height: 0;
            isolation: isolate;
        }

        /* TULISAN BLUSH & BLOOM BESAR DI BELAKANG */
        .hero-title {
            position: absolute;

            top: 12%;
            left: 50%;
            transform: translateX(-50%);

            width: 100%;
            padding: 0 20px;

            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(62px, 9.7vw, 175px);
            font-weight: 700;
            letter-spacing: -0.065em;
            line-height: 1.1;

            color: #76083d;
            text-align: center;
            white-space: nowrap;

            z-index: 1;
            pointer-events: none;
        }

        /* FOTO BUNGA DI DEPAN TULISAN */
        .bouquet-area {
            position: absolute;

            bottom: -2%;
            left: 50%;
            transform: translateX(-50%);

            width: min(49vw, 580px);
            height: 92%;

            display: flex;
            align-items: flex-end;
            justify-content: center;

            z-index: 2;
            pointer-events: none;
        }

        .bouquet-image {
            display: block;
            width: 110%;
            height: 110%;

            object-fit: contain;
            object-position: bottom center;

            /*
              Foto asli memiliki background putih.
              Mask ini melembutkan pinggiran foto
              agar menyatu dengan background halaman.
            */
            -webkit-mask-image:
                radial-gradient(
                    ellipse 64% 66% at 50% 54%,
                    black 56%,
                    transparent 100%
                );

            mask-image:
                radial-gradient(
                    ellipse 64% 66% at 50% 54%,
                    black 56%,
                    transparent 100%
                );
        }

        /* DEKORASI RINGAN */
        .corner-label {
            position: absolute;
            bottom: 38px;
            left: 50px;

            font-size: 12px;
            font-weight: 700;
            letter-spacing: 3px;
            color: #b9758d;

            z-index: 3;
        }

        .corner-year {
            position: absolute;
            bottom: 38px;
            right: 50px;

            font-size: 12px;
            font-weight: 600;
            letter-spacing: 2px;
            color: #b9758d;

            z-index: 3;
        }

        /* LAYAR LAPTOP PENDEK */
        @media (max-height: 780px) and (min-width: 801px) {
            .dashboard-outer {
                padding: 12px;
            }

            .dashboard {
                height: calc(100vh - 24px);
            }

            .navbar {
                padding: 18px 36px;
            }

            .hero-title {
                top: 7%;
                font-size: clamp(62px, 9vw, 150px);
            }

            .bouquet-area {
                height: 94%;
            }

            .corner-label,
            .corner-year {
                bottom: 20px;
            }
        }

        /* TABLET */
        @media (max-width: 1000px) {
            .hero-title {
                font-size: clamp(55px, 9.3vw, 105px);
            }

            .bouquet-area {
                width: min(62vw, 530px);
            }
        }

        /* MOBILE */
        @media (max-width: 800px) {
            .dashboard-outer {
                padding: 12px;
            }

            .dashboard {
                height: calc(100dvh - 24px);
                min-height: 520px;
                border-radius: 24px;
            }

            .navbar {
                gap: 16px;
                padding: 22px;
                flex-wrap: wrap;
            }

            .nav-link {
                font-size: 13px;
            }

            .logout-btn {
                padding: 11px 17px;
                font-size: 13px;
            }

            .hero-title {
                top: 10%;
                font-size: clamp(31px, 8.5vw, 72px);
                letter-spacing: -0.06em;
                padding: 0 8px;
            }

            .bouquet-area {
                width: 90%;
                height: 88%;
                bottom: 0;
            }

            .corner-label {
                left: 18px;
                bottom: 20px;
                font-size: 9px;
                letter-spacing: 1px;
            }

            .corner-year {
                right: 18px;
                bottom: 20px;
                font-size: 9px;
            }
        }
    </style>
</head>

<body>

<div class="dashboard-outer">

    <div class="dashboard">

        <!-- NAVBAR: HANYA 3 MENU -->
        <nav class="navbar">

            <!-- DASHBOARD -->
            <a
                href="{{ route('dashboard') }}"
                class="nav-link"
            >
                Dashboard
            </a>

            <!-- HOME / MASTER DATA -->
            <a
                href="{{ route('master.hub') }}"
                class="nav-link"
            >
                Home
            </a>

            <!-- LOGOUT -->
            <form
                action="{{ route('logout') }}"
                method="POST"
                class="logout-form"
            >
                @csrf

                <button
                    type="submit"
                    class="logout-btn"
                >
                    Logout
                </button>

            </form>

        </nav>

        <!-- HERO UTAMA -->
        <main class="hero">

            <!-- JUDUL DI BELAKANG BUNGA -->
            <h1 class="hero-title">
                Blush &amp; Bloom
            </h1>

            <!-- FOTO BUNGA DI DEPAN JUDUL -->
            <div class="bouquet-area">

                <img
                    src="{{ asset('images/bouquet-dashboard.jpg') }}"
                    alt="Buket bunga Blush & Bloom"
                    class="bouquet-image"
                >

            </div>

            <!-- HIASAN TEKS KECIL, BUKAN TOMBOL -->
            <div class="corner-label">
                BLUSH & BLOOM
            </div>

            <div class="corner-year">
                EST. 2026
            </div>

        </main>

    </div>

</div>

</body>
</html>
