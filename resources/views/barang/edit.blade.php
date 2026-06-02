<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
</head>
<body>
    <h1>Edit Barang</h1>

    <form action="{{ route('barang.update', $barang->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Barang</label><br>
        <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}" required><br><br>

        <label>Harga Beli</label><br>
        <input type="number" name="harga_beli" value="{{ $barang->harga_beli }}" required><br><br>

        <label>Harga Jual</label><br>
        <input type="number" name="harga_jual" value="{{ $barang->harga_jual }}" required><br><br>

        <label>Stok</label><br>
        <input type="number" name="stok" value="{{ $barang->stok }}" required><br><br>

        <button type="submit">Update</button>
    </form>

    <br>

    <a href="{{ route('barang.index') }}">Kembali</a>
</body>
</html>