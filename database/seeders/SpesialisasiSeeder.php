<?php

namespace Database\Seeders;

use App\Models\Spesialisasi;
use Illuminate\Database\Seeder;

class SpesialisasiSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['kode' => 'SP-UM', 'nama' => 'Umum', 'deskripsi' => 'Dokter gigi / dokter umum'],
            ['kode' => 'SP-ORT', 'nama' => 'Ortodonti', 'deskripsi' => 'Perawatan susunan gigi & rahang'],
            ['kode' => 'SP-KG', 'nama' => 'Konservasi Gigi', 'deskripsi' => 'Perawatan & restorasi gigi'],
            ['kode' => 'SP-PER', 'nama' => 'Periodonti', 'deskripsi' => 'Jaringan gusi & penyangga gigi'],
            ['kode' => 'SP-BM', 'nama' => 'Bedah Mulut', 'deskripsi' => 'Bedah mulut & maksilofasial'],
            ['kode' => 'SP-PRO', 'nama' => 'Prostodonsia', 'deskripsi' => 'Gigi tiruan & rehabilitasi'],
            ['kode' => 'SP-KGA', 'nama' => 'Kedokteran Gigi Anak', 'deskripsi' => 'Perawatan gigi anak'],
            ['kode' => 'SP-PD', 'nama' => 'Penyakit Dalam', 'deskripsi' => 'Spesialis penyakit dalam'],
            ['kode' => 'SP-A', 'nama' => 'Anak', 'deskripsi' => 'Spesialis kesehatan anak'],
            ['kode' => 'SP-JP', 'nama' => 'Jantung', 'deskripsi' => 'Spesialis jantung & pembuluh darah'],
            ['kode' => 'SP-OG', 'nama' => 'Kandungan', 'deskripsi' => 'Spesialis obstetri & ginekologi'],
            ['kode' => 'SP-B', 'nama' => 'Bedah', 'deskripsi' => 'Spesialis bedah umum'],
            ['kode' => 'SP-M', 'nama' => 'Mata', 'deskripsi' => 'Spesialis kesehatan mata'],
            ['kode' => 'SP-THT', 'nama' => 'THT', 'deskripsi' => 'Telinga, hidung, tenggorokan'],
            ['kode' => 'SP-KK', 'nama' => 'Kulit dan Kelamin', 'deskripsi' => 'Dermatologi & venereologi'],
            ['kode' => 'SP-S', 'nama' => 'Saraf', 'deskripsi' => 'Spesialis neurologi'],
            ['kode' => 'SP-PK', 'nama' => 'Patologi Klinik', 'deskripsi' => 'Spesialis patologi klinik'],
            ['kode' => 'SP-U', 'nama' => 'Urologi', 'deskripsi' => 'Spesialis urologi'],
            ['kode' => 'SP-AN', 'nama' => 'Anestesi', 'deskripsi' => 'Spesialis anestesiologi'],
            ['kode' => 'SP-OR', 'nama' => 'Ortopedi', 'deskripsi' => 'Spesialis tulang & sendi'],
            ['kode' => 'SP-RAD', 'nama' => 'Radiologi', 'deskripsi' => 'Spesialis radiologi'],
            ['kode' => 'SP-P', 'nama' => 'Paru', 'deskripsi' => 'Spesialis pulmonologi'],
        ];

        foreach ($items as $item) {
            Spesialisasi::firstOrCreate(
                ['nama' => $item['nama']],
                ['kode' => $item['kode'], 'deskripsi' => $item['deskripsi'], 'status' => 'aktif']
            );
        }
    }
}
