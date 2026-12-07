<?php

namespace Database\Seeders;

use App\Models\Apotek;
use Illuminate\Database\Seeder;

class ApotekSeeder extends Seeder
{
    public function run(): void
    {
        $obats = [
            ['kode_obat' => 'OBT-001', 'harga_jual' => 500, 'nama_obat' => 'Paracetamol 500mg', 'kategori' => 'Analgesik', 'satuan' => 'Tablet', 'tanggal_kadaluarsa' => '2028-06-30', 'deskripsi' => 'Obat pereda nyeri dan demam', 'status' => 'tersedia'],
            ['kode_obat' => 'OBT-002', 'harga_jual' => 2000, 'nama_obat' => 'Amoxicillin 500mg', 'kategori' => 'Antibiotik', 'satuan' => 'Kapsul', 'tanggal_kadaluarsa' => '2027-10-15', 'deskripsi' => 'Antibiotik untuk infeksi bakteri', 'status' => 'tersedia'],
            ['kode_obat' => 'OBT-003', 'harga_jual' => 3000, 'nama_obat' => 'Omeprazole 20mg', 'kategori' => 'Antasida', 'satuan' => 'Kapsul', 'tanggal_kadaluarsa' => '2028-03-20', 'deskripsi' => 'Obat maag dan asam lambung', 'status' => 'tersedia'],
            ['kode_obat' => 'OBT-004', 'harga_jual' => 1500, 'nama_obat' => 'Ibuprofen 400mg', 'kategori' => 'Analgesik', 'satuan' => 'Tablet', 'tanggal_kadaluarsa' => '2027-08-30', 'deskripsi' => 'Anti inflamasi dan pereda nyeri', 'status' => 'tersedia'],
            ['kode_obat' => 'OBT-005', 'harga_jual' => 1000, 'nama_obat' => 'Cetirizine 10mg', 'kategori' => 'Antihistamin', 'satuan' => 'Tablet', 'tanggal_kadaluarsa' => '2028-01-15', 'deskripsi' => 'Obat alergi', 'status' => 'tersedia'],
            ['kode_obat' => 'OBT-006', 'harga_jual' => 2500, 'nama_obat' => 'Metformin 500mg', 'kategori' => 'Antidiabetes', 'satuan' => 'Tablet', 'tanggal_kadaluarsa' => '2027-11-20', 'deskripsi' => 'Obat diabetes tipe 2', 'status' => 'tersedia'],
            ['kode_obat' => 'OBT-007', 'harga_jual' => 2000, 'nama_obat' => 'Amlodipine 5mg', 'kategori' => 'Antihipertensi', 'satuan' => 'Tablet', 'tanggal_kadaluarsa' => '2028-02-28', 'deskripsi' => 'Obat tekanan darah tinggi', 'status' => 'tersedia'],
            ['kode_obat' => 'OBT-008', 'harga_jual' => 45000, 'nama_obat' => 'Salbutamol Inhaler', 'kategori' => 'Bronkodilator', 'satuan' => 'Inhaler', 'tanggal_kadaluarsa' => '2027-09-10', 'deskripsi' => 'Obat asma', 'status' => 'tersedia'],
            ['kode_obat' => 'OBT-009', 'harga_jual' => 500, 'nama_obat' => 'Vitamin C 1000mg', 'kategori' => 'Vitamin', 'satuan' => 'Tablet', 'tanggal_kadaluarsa' => '2028-06-30', 'deskripsi' => 'Suplemen vitamin C', 'status' => 'tersedia'],
            ['kode_obat' => 'OBT-010', 'harga_jual' => 15000, 'nama_obat' => 'Antasida Sirup', 'kategori' => 'Antasida', 'satuan' => 'Sirup', 'tanggal_kadaluarsa' => '2027-07-15', 'deskripsi' => 'Obat maag cair', 'status' => 'tersedia'],
            ['kode_obat' => 'OBT-011', 'harga_jual' => 1200, 'nama_obat' => 'Loperamide 2mg', 'kategori' => 'Antidiare', 'satuan' => 'Kapsul', 'tanggal_kadaluarsa' => '2027-12-01', 'deskripsi' => 'Obat diare', 'status' => 'habis'],
            ['kode_obat' => 'OBT-012', 'harga_jual' => 800, 'nama_obat' => 'Dexamethasone 0.5mg', 'kategori' => 'Kortikosteroid', 'satuan' => 'Tablet', 'tanggal_kadaluarsa' => '2028-04-10', 'deskripsi' => 'Anti inflamasi', 'status' => 'tersedia'],
        ];

        Apotek::upsert($obats, ['kode_obat'], ['harga_jual', 'nama_obat', 'kategori', 'satuan', 'tanggal_kadaluarsa', 'deskripsi', 'status']);
    }
}
