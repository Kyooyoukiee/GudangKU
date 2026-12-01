<?php

namespace App\Imports;

use App\Models\Gudang;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GudangImport implements ToCollection, WithHeadingRow
{
    // Untuk menghitung berapa barang yang berhasil masuk
    public $jumlahMasuk = 0;

    // Untuk menampung semua pesan kesalahan
    public $pesanError = [];

    public function collection(Collection $rows): void
    {
        // Untuk mencatat kode barang yang sudah dibaca dari file
        $kodeDiFile = [];
        // TAHAP 1: periksa semua baris dulu
        foreach ($rows as $index => $row) {
            // +2 karena baris 1 di Excel adalah judul kolom
            $nomorBaris = $index + 1;
            // Lewati baris yang benar-benar kosong
            if ($row->filter()->isEmpty()) {
                continue;
            }
            $validator = Validator::make($row->toArray(), [
                'no' => 'required|unique:gudangs,no',
                'nama_barang' => 'required',
                'stok' => 'required|integer|min:0',
                'harga' => 'required',
            ], [
                'no.required' => 'No wajib diisi.',
                'no.unique' => 'No sudah terdaftar di database.',
                'nama_barang.required' => 'Nama barang wajib diisi.',
                'stok.required' => 'Stok wajib diisi.',
                'stok.integer' => 'Stok harus berupa angka bulat.',
                'stok.min' => 'Stok tidak boleh kurang dari 0.',
                'harga.required' => 'Harga wajib diisi.',
            ]);
            // Simpan setiap pesan kesalahan, lengkap dengan nomor barisnya
            foreach ($validator->errors()->all() as $pesan) {
                $this->pesanError[] = 'Baris '.$nomorBaris.': '.$pesan;
            }
            // Cek kode barang yang muncul dua kali di file yang sama
            $kode = $row['no'];
            if ($kode && in_array($kode, $kodeDiFile)) {
                $this->pesanError[] = 'Baris '.$nomorBaris.': No '.$kode.' muncul lebih dari sekali di file.';
            }
            $kodeDiFile[] = $kode;
        }

        // Kalau ada kesalahan, berhenti di sini. Tidak ada data yang
        if (count($this->pesanError) > 0) {
            return;
        }
        // TAHAP 2: semua baris benar, baru simpan ke database
        foreach ($rows as $row) {
            if ($row->filter()->isEmpty()) {
                continue;
            }
            Gudang::create([
                'no' => $row['no'],
                'nama_barang' => $row['nama_barang'],
                'stok' => $row['stok'],
                'harga' => $row['harga'],
            ]);
            $this->jumlahMasuk++;
        }
    }
}
