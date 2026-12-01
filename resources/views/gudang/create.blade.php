<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Daftar Gudang</title>
</head>
<body>
    <h1>Tambah Daftar Gudang</h1>
    <form action="{{ route('gudang.store') }}" method="POST" novalidate>
        @csrf
        <label for="no">Nomor:</label><br>
        <input type="number" id="no" value="{{ $nomorOtomatis }}" readonly>
        <br><br>
        <label for="nama_barang">Nama Barang:</label><br>
        <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang') }}" required>
        @error('nama_barang')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>
        <label for="stok">Stok:</label><br>
        <input type="number" id="stok" name="stok" value="{{ old('stok') }}" required>
        @error('stok')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>
        <label for="harga">Harga:</label><br>
        <input type="number" id="harga" name="harga" value="{{ old('harga') }}" required>
        @error('harga')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>
        <button type="submit">Simpan</button>
    </form>
    <br>
    <a href="{{ route('gudang.index') }}">Kembali ke Daftar Gudang</a>
</body>
</html>
