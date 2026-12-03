
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Retur Barang | Blush & Bloom</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px;
            font-family: Arial, sans-serif;
            color: #49323d;
            background: #fff;
        }

        h1 {
            font-family: Georgia, serif;
            font-weight: normal;
            font-size: 28px;
            margin: 0 0 8px;
        }

        .subtitle {
            color: #888;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #f3dce6;
            border-radius: 12px;
        }

        table {
            width: 100%;
            min-width: 850px;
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
            white-space: nowrap;
        }

        td {
            padding: 14px 12px;
            border-top: 1px solid #f3e8ed;
        }

        tbody tr:hover {
            background: #fffafd;
        }

        .vendor {
            font-weight: bold;
            color: #654657;
        }

        .number {
            text-align: right;
            white-space: nowrap;
        }

        .reason {
            color: #a34a4a;
        }

        .empty {
            text-align: center;
            padding: 45px;
            color: #999;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #fff0ef;
            color: #b84d4d;
            font-size: 11px;
            font-weight: bold;
        }

        @media(max-width: 600px) {
            body {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <h1>Retur Barang</h1>

    <p class="subtitle">
        Daftar barang pengadaan yang dibatalkan.
    </p>

    <div class="table-container">

        <table>

            <thead>
                <tr>
                    <th>Tanggal Retur</th>
                    <th>Vendor</th>
                    <th>Nama Barang</th>
                    <th class="number">Jumlah</th>
                    <th class="number">Harga Satuan</th>
                    <th class="number">Subtotal</th>
                    <th>Alasan</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($returBarangs as $item)

                    <tr>

                        <td>
                            {{ \Carbon\Carbon::parse(
                                $item->tanggal_retur
                            )->format('d/m/Y H:i') }}
                        </td>

                        <td class="vendor">
                            {{ $item->nama_vendor }}
                        </td>

                        <td>
                            {{ $item->nama_barang }}
                        </td>

                        <td class="number">
                            {{ number_format($item->jumlah, 0, ',', '.') }}
                        </td>

                        <td class="number">
                            Rp {{ number_format(
                                $item->harga_satuan_terima,
                                0, ',', '.'
                            ) }}
                        </td>

                        <td class="number">
                            Rp {{ number_format(
                                $item->subtotal_retur,
                                0, ',', '.'
                            ) }}
                        </td>

                        <td class="reason">
                            {{ $item->alasan }}
                        </td>

                        <td>
                            <span class="status">BATAL</span>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="empty">
                            Belum ada barang yang dibatalkan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</body>
</html>
