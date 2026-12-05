<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            WorkScheduleSeeder::class,
            SpesialisasiSeeder::class,
            PoliSeeder::class,
            DokterSeeder::class,
            PerawatSeeder::class,
            PasienSeeder::class,
            ApotekSeeder::class,
            ObatReferenceSeeder::class,
            ScheduleAssignmentSeeder::class,
            RegistrasiSeeder::class,
            RekamMedisSeeder::class,
        ]);
    }
}
