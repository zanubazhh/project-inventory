
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penerimaan Barang | Blush & Bloom</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px;
            background: #fff;
            font-family: Arial, sans-serif;
            color: #49323d;
        }

        h1 {
            font-family: Georgia, serif;
            font-size: 28px;
            font-weight: normal;
            margin: 0 0 8px;
        }

        .subtitle {
            color: #888;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .alert {
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .success {
            background: #e8f4e9;
            color: #27633c;
        }

        .error {
            background: #fbe8e6;
            color: #a13c36;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #f3dce6;
            border-radius: 12px;
        }

        table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
            font-size: 13px;
        }

        thead {
            background: #fff3f7;
        }

        th {
            padding: 15px 12px;
            text-align: left;
            color: #81566b;
            font-weight: bold;
            white-space: nowrap;
        }

        td {
            padding: 14px 12px;
            border-top: 1px solid #f3e8ed;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fffafd;
        }

        .number {
            text-align: right;
            white-space: nowrap;
        }

        .vendor {
            font-weight: bold;
            color: #654657;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #fff2d9;
            color: #98651d;
            font-size: 11px;
            font-weight: bold;
        }

        .actions {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 105px;
        }

        .btn {
            border: none;
            border-radius: 7px;
            padding: 9px 12px;
            cursor: pointer;
            font-size: 11px;
            font-weight: bold;
            width: 100%;
        }

        .btn-finish {
            background: #d95791;
            color: white;
        }

        .btn-finish:hover {
            background: #bd4278;
        }

        .btn-cancel {
            background: #fff;
            border: 1px solid #e5caca;
            color: #a34a4a;
        }

        .btn-cancel:hover {
            background: #fff0ef;
        }

        .empty {
            text-align: center;
            padding: 45px;
            color: #999;
        }

        .total-info {
            margin-top: 18px;
            color: #887e78;
            font-size: 12px;
        }

        /* HISTORY PENERIMAAN */

        .history-section {
            margin-top: 38px;
        }

        .history-title {
            font-family: Georgia, serif;
            font-size: 25px;
            font-weight: normal;
            margin: 0 0 8px;
        }

        .history-subtitle {
            color: #888;
            font-size: 13px;
            margin: 0 0 18px;
        }

        @media(max-width: 600px) {
            body {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <h1>Penerimaan Barang</h1>

    <p class="subtitle">
        Daftar seluruh barang pengadaan dari semua vendor.
    </p>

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

    {{-- TABEL PENERIMAAN --}}

    <div class="table-container">

        <table>

            <thead>
                <tr>
                    <th>Vendor</th>
                    <th>Nama Barang</th>
                    <th class="number">Harga Satuan</th>
                    <th class="number">Jumlah</th>
                    <th class="number">Subtotal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pengadaans as $pengadaan)

                    @php
                        $items = $detailPengadaans->get(
                            $pengadaan->idpengadaan,
                            collect()
                        );

                        $rowCount = max($items->count(), 1);
                    @endphp

                    @forelse($items as $index => $item)

                        <tr>

                            @if($index === 0)
                                <td rowspan="{{ $rowCount }}"
                                    class="vendor">
                                    {{ $pengadaan->nama_vendor }}
                                </td>
                            @endif

                            <td>
                                {{ $item->nama }}
                            </td>

                            <td class="number">
                                Rp {{ number_format(
                                    $item->harga_satuan,
                                    0, ',', '.'
                                ) }}
                            </td>

                            <td class="number">
                                {{ $item->jumlah }}
                            </td>

                            <td class="number">
                                Rp {{ number_format(
                                    $item->sub_total,
                                    0, ',', '.'
                                ) }}
                            </td>

                            @if($index === 0)

                                <td rowspan="{{ $rowCount }}">
                                    <span class="status">
                                        PROSES
                                    </span>
                                </td>

                                <td rowspan="{{ $rowCount }}">

                                    <div class="actions">

                                        {{-- SELESAIKAN --}}

                                        <form
                                            method="POST"
                                            action="{{ route(
                                                'penerimaan.selesai',
                                                $pengadaan->idpengadaan
                                            ) }}"
                                            onsubmit="return confirm(
                                                'Selesaikan pengadaan ini dan masukkan barang ke stok?'
                                            )"
                                        >
                                            @csrf

                                            <button
                                                type="submit"
                                                class="btn btn-finish">
                                                Selesaikan
                                            </button>
                                        </form>

                                        {{-- BATALKAN --}}

                                        <form
                                            method="POST"
                                            action="{{ route(
                                                'penerimaan.batal',
                                                $pengadaan->idpengadaan
                                            ) }}"
                                            onsubmit="return confirm(
                                                'Yakin ingin membatalkan pengadaan ini?'
                                            )"
                                        >
                                            @csrf

                                            <button
                                                type="submit"
                                                class="btn btn-cancel">
                                                Batalkan
                                            </button>
                                        </form>

                                    </div>

                                </td>

                            @endif

                        </tr>

                    @empty

                        <tr>
                            <td class="vendor">
                                {{ $pengadaan->nama_vendor }}
                            </td>

                            <td colspan="4">
                                Belum ada barang.
                            </td>

                            <td>
                                <span class="status">
                                    PROSES
                                </span>
                            </td>

                            <td>
                                <div class="actions">
                                    <form
                                        method="POST"
                                        action="{{ route(
                                            'penerimaan.batal',
                                            $pengadaan->idpengadaan
                                        ) }}"
                                    >
                                        @csrf

                                        <button
                                            class="btn btn-cancel"
                                            type="submit">
                                            Batalkan
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                @empty

                    <tr>
                        <td colspan="7" class="empty">
                            Belum ada barang pengadaan yang berstatus Proses.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="total-info">
        Total transaksi dalam proses:
        <strong>{{ $pengadaans->count() }}</strong>
    </div>


    {{-- ====================================== --}}
    {{-- HISTORY PENERIMAAN --}}
    {{-- ====================================== --}}

    <section class="history-section">

        <h2 class="history-title">
            History Penerimaan
        </h2>

        <p class="history-subtitle">
            Riwayat barang yang sudah berhasil diterima dari semua vendor.
        </p>

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>Tanggal Penerimaan</th>
                        <th>Vendor</th>
                        <th>Nama Barang</th>
                        <th class="number">Jumlah Terima</th>
                        <th class="number">Harga Satuan Terima</th>
                        <th class="number">Subtotal Terima</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($historyPenerimaan as $item)

                        <tr>

                            <td>
                                {{ \Carbon\Carbon::parse(
                                    $item->tanggal_penerimaan
                                )->format('d/m/Y H:i') }}
                            </td>

                            <td class="vendor">
                                {{ $item->nama_vendor }}
                            </td>

                            <td>
                                {{ $item->nama_barang }}
                            </td>

                            <td class="number">
                                {{ number_format(
                                    $item->jumlah_terima,
                                    0, ',', '.'
                                ) }}
                            </td>

                            <td class="number">
                                Rp {{ number_format(
                                    $item->harga_satuan_terima,
                                    0, ',', '.'
                                ) }}
                            </td>

                            <td class="number">
                                Rp {{ number_format(
                                    $item->sub_total_terima,
                                    0, ',', '.'
                                ) }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada riwayat penerimaan barang.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

</body>
</html>
