<?php

namespace App\Http\Controllers;

use App\Imports\GudangImport;
use App\Models\Gudang;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class GudangController extends Controller
{
    public function index()
    {
        $daftarBarang = Gudang::all();

        return view('gudang.index', [
            'daftarBarang' => $daftarBarang,
        ]);
    }

    public function create(Request $request)
    {
        // 1. Cek file yang diupload
        $request->validate([
            'file_excel' => 'required|file|mimes:xlsx,xls|max:2048',
        ], [
            'file_excel.required' => 'Pilih file Excel terlebih dahulu.',
            'file_excel.mimes' => 'File harus berformat .xlsx atau .xls.',
            'file_excel.max' => 'Ukuran file maksimal 2 MB.',
            'file_excel.uploaded' => 'File gagal diunggah, kemungkinan ukurannya terlalu besar.',
        ]);
        // 2. Proses import
        $import = new GudangImport;
        Excel::import($import, $request->file('file_excel'));
        // 3. Kalau ada kesalahan di isi file, tampilkan semua pesannya
        if (count($import->pesanError) > 0) {
            return redirect()->route('gudang.index')
                ->with('errorImport', $import->pesanError);
        }

        // 4. Kembali ke daftar barang dengan pesan berhasil
        return redirect()->route('gudang.index')
            ->with('success', 'Data berhasil diimpor: '.$import->jumlahMasuk.' barang.');
    }

    public function showCreateForm(): View
    {
        return view('gudang.create', [
            'nomorOtomatis' => (int) Gudang::max('no') + 1,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Validasi input
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
        ], [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa angka bulat.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga tidak boleh kurang dari 0.',
        ]);

        // Simpan data barang baru ke database
        Gudang::create([
            'no' => (int) Gudang::max('no') + 1,
            'nama_barang' => $request->input('nama_barang'),
            'stok' => $request->input('stok'),
            'harga' => $request->input('harga'),
        ]);

        return redirect()->route('gudang.index')
            ->with('success', 'Barang baru berhasil ditambahkan.');
    }
}
