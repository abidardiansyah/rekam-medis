<?php

namespace Database\Seeders;

use App\Models\ObatReference;
use Illuminate\Database\Seeder;

class ObatReferenceSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Kategori
            ['type' => 'kategori', 'name' => 'Analgesik', 'description' => 'Pereda nyeri dan demam'],
            ['type' => 'kategori', 'name' => 'Antibiotik', 'description' => 'Anti infeksi bakteri'],
            ['type' => 'kategori', 'name' => 'Antasida', 'description' => 'Obat maag & asam lambung'],
            ['type' => 'kategori', 'name' => 'Antihistamin', 'description' => 'Obat alergi'],
            ['type' => 'kategori', 'name' => 'Kortikosteroid', 'description' => 'Anti inflamasi'],
            ['type' => 'kategori', 'name' => 'Vitamin', 'description' => 'Suplemen & vitamin'],

            // Satuan
            ['type' => 'satuan', 'name' => 'Tablet', 'description' => 'Satuan per tablet'],
            ['type' => 'satuan', 'name' => 'Kapsul', 'description' => 'Satuan per kapsul'],
            ['type' => 'satuan', 'name' => 'Botol', 'description' => 'Kemasan botol / sirup'],
            ['type' => 'satuan', 'name' => 'Strip', 'description' => 'Kemasan per strip'],
            ['type' => 'satuan', 'name' => 'Tube', 'description' => 'Kemasan salep / gel'],
            ['type' => 'satuan', 'name' => 'Inhaler', 'description' => 'Alat semprot pernapasan'],

            // Golongan
            ['type' => 'golongan', 'name' => 'Obat Bebas', 'description' => 'Lingkaran hijau, tanpa resep'],
            ['type' => 'golongan', 'name' => 'Obat Bebas Terbatas', 'description' => 'Lingkaran biru, peringatan khusus'],
            ['type' => 'golongan', 'name' => 'Obat Keras', 'description' => 'Lingkaran merah K, wajib resep dokter'],
            ['type' => 'golongan', 'name' => 'Narkotika / Psikotropika', 'description' => 'Pengawasan ketat & resep khusus'],
            ['type' => 'golongan', 'name' => 'Suplemen & Herbal', 'description' => 'Suplemen kesehatan'],
        ];

        foreach ($items as $item) {
            ObatReference::firstOrCreate(
                ['type' => $item['type'], 'name' => $item['name']],
                ['description' => $item['description']]
            );
        }
    }
}
