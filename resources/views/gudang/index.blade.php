<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>GudangKU</title>
</head>

<body>
    <h1>Pendataan Barang Gudang</h1>
    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif
    @if (session('errorImport'))
        <p style="color: red;">Import dibatalkan, tidak ada data yang disimpan.
            Perbaiki baris berikut di file Excel, lalu upload ulang:</p>
        <ul style="color: red;">
            @foreach (session('errorImport') as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    @endif
    <h3>Import Data dari Excel</h3>
    <form action="{{ route('gudang.create') }}" method="POST" enctype="multipart/form-data"
        onsubmit="this.querySelector('button').disabled = true;
        this.querySelector('button').innerText = 'Mengimpor data, mohon tunggu...';">
        @csrf
        <label for="file_excel">Pilih file Excel (.xlsx atau .xls)</label>
        <br>
        <input type="file" id="file_excel" name="file_excel" accept=".xlsx,.xls">
        <button type="submit">Import</button>
        @error('file_excel')
            <p style="color: red;">{{ $message }}</p>
        @enderror
    </form>
    <p>
        Belum punya format file?
        <a href="{{ asset('template/template-gudang.xlsx') }}" download>Download template Excel</a>
    </p>
    <p>
        <a href="{{ route('gudang.create') }}">Tambah Barang Baru Secara Manual</a>
    </p>
    <h3>Daftar Barang (Total: {{ $daftarBarang->count() }} barang)</h3>
    <table border="1" cellpadding="8">
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Stok</th>
            <th>Harga</th>
        </tr>
        @forelse ($daftarBarang as $barang)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $barang->nama_barang }}</td>
                <td>{{ $barang->stok }}</td>
                <td>{{ $barang->harga }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4">Belum ada data barang.</td>
            </tr>
        @endforelse
    </table>
</body>

</html>
