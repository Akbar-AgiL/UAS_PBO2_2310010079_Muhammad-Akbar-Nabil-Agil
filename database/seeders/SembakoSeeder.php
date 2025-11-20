<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sembako;

class SembakoSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode_barang' => 'SBK001', 'nama_barang' => 'Beras Medium', 'kategori' => 'Bahan Pokok', 'satuan' => 'Kg', 'harga' => 12000, 'stok' => 50],
            ['kode_barang' => 'SBK002', 'nama_barang' => 'Beras Premium', 'kategori' => 'Bahan Pokok', 'satuan' => 'Kg', 'harga' => 15000, 'stok' => 40],
            ['kode_barang' => 'SBK003', 'nama_barang' => 'Minyak Goreng 1L', 'kategori' => 'Minyak', 'satuan' => 'Botol', 'harga' => 14000, 'stok' => 60],
            ['kode_barang' => 'SBK004', 'nama_barang' => 'Gula Pasir 1Kg', 'kategori' => 'Bahan Pokok', 'satuan' => 'Kg', 'harga' => 13500, 'stok' => 35],
            ['kode_barang' => 'SBK005', 'nama_barang' => 'Telur Ayam', 'kategori' => 'Protein', 'satuan' => 'Kg', 'harga' => 26000, 'stok' => 30],
            ['kode_barang' => 'SBK006', 'nama_barang' => 'Tepung Terigu 1Kg', 'kategori' => 'Bahan Pokok', 'satuan' => 'Kg', 'harga' => 12000, 'stok' => 45],
            ['kode_barang' => 'SBK007', 'nama_barang' => 'Mie Instan', 'kategori' => 'Makanan', 'satuan' => 'Bungkus', 'harga' => 3000, 'stok' => 100],
            ['kode_barang' => 'SBK008', 'nama_barang' => 'Garam Halus', 'kategori' => 'Bahan Pokok', 'satuan' => 'Pack', 'harga' => 4000, 'stok' => 80],
            ['kode_barang' => 'SBK009', 'nama_barang' => 'Sabun Cuci Piring', 'kategori' => 'Kebersihan', 'satuan' => 'Botol', 'harga' => 6000, 'stok' => 55],
            ['kode_barang' => 'SBK010', 'nama_barang' => 'Sabun Mandi', 'kategori' => 'Kebersihan', 'satuan' => 'Bungkus', 'harga' => 3500, 'stok' => 70],
            ['kode_barang' => 'SBK011', 'nama_barang' => 'Kopi Sachet', 'kategori' => 'Minuman', 'satuan' => 'Bungkus', 'harga' => 2000, 'stok' => 150],
            ['kode_barang' => 'SBK012', 'nama_barang' => 'Teh Celup', 'kategori' => 'Minuman', 'satuan' => 'Kotak', 'harga' => 9000, 'stok' => 40],
            ['kode_barang' => 'SBK013', 'nama_barang' => 'Susu Bubuk', 'kategori' => 'Minuman', 'satuan' => 'Kotak', 'harga' => 25000, 'stok' => 25],
            ['kode_barang' => 'SBK014', 'nama_barang' => 'Kecap Manis', 'kategori' => 'Bumbu', 'satuan' => 'Botol', 'harga' => 12000, 'stok' => 30],
            ['kode_barang' => 'SBK015', 'nama_barang' => 'Saus Sambal', 'kategori' => 'Bumbu', 'satuan' => 'Botol', 'harga' => 10000, 'stok' => 30],
            ['kode_barang' => 'SBK016', 'nama_barang' => 'Bawang Merah', 'kategori' => 'Sayuran', 'satuan' => 'Kg', 'harga' => 28000, 'stok' => 20],
            ['kode_barang' => 'SBK017', 'nama_barang' => 'Bawang Putih', 'kategori' => 'Sayuran', 'satuan' => 'Kg', 'harga' => 27000, 'stok' => 18],
            ['kode_barang' => 'SBK018', 'nama_barang' => 'Kentang', 'kategori' => 'Sayuran', 'satuan' => 'Kg', 'harga' => 16000, 'stok' => 35],
            ['kode_barang' => 'SBK019', 'nama_barang' => 'Wortel', 'kategori' => 'Sayuran', 'satuan' => 'Kg', 'harga' => 15000, 'stok' => 30],
            ['kode_barang' => 'SBK020', 'nama_barang' => 'Cabe Merah', 'kategori' => 'Sayuran', 'satuan' => 'Kg', 'harga' => 40000, 'stok' => 15],
        ];

        foreach ($data as $item) {
            Sembako::create($item);
        }
    }
}
