<?php

namespace Database\Seeders;

use App\Models\Poli;
use Illuminate\Database\Seeder;

class PoliSeeder extends Seeder
{
    public function run(): void
    {
        $polis = [
            ['POL-01', 'Poli Gigi Umum', 'Ruang 01', 'aktif'],
            ['POL-02', 'Poli Gigi Anak', 'Ruang 02', 'aktif'],
            ['POL-03', 'Poli Ortodonti', 'Ruang 03', 'aktif'],
            ['POL-04', 'Poli Konservasi Gigi', 'Ruang 04', 'aktif'],
            ['POL-05', 'Poli Bedah Mulut', 'Ruang 05', 'nonaktif'],
        ];

        foreach ($polis as $index => [$kode, $nama, $ruangan, $status]) {
            Poli::firstOrCreate(
                ['nama' => $nama],
                compact('kode', 'ruangan', 'status') + ['kode_antrean' => chr(65 + $index)]
            );
        }
    }
}
