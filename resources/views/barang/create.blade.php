<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang - Pinkies Cafe</title>
</head>
<body>

    <h1>Tambah Barang</h1>

    <form method="POST" action="{{ route('barang.store') }}">

        @csrf

        @include('barang._form')

        <br>

        <button type="submit">
            Simpan
        </button>

        <a href="{{ route('barang.index') }}">
            Kembali
        </a>

    </form>

</body>
</html>
