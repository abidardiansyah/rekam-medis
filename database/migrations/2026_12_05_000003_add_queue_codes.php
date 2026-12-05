<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('polis', function (Blueprint $table) {
            $table->string('kode_antrean', 3)->nullable()->unique();
        });
        foreach (['Poli Gigi Umum', 'Poli Gigi Anak', 'Poli Ortodonti', 'Poli Konservasi Gigi', 'Poli Bedah Mulut'] as $i => $nama) {
            DB::table('polis')->where('nama', $nama)->update(['kode_antrean' => chr(65 + $i)]);
        }
        Schema::table('registrasis', function (Blueprint $table) {
            $table->foreignId('poli_id')->nullable()->constrained('polis')->restrictOnDelete();
            $table->unsignedInteger('urutan_antrean')->nullable();
            $table->unique(['tanggal_kunjungan', 'poli_id', 'urutan_antrean']);
        });
    }

    public function down(): void
    {
        Schema::table('registrasis', function (Blueprint $table) {
            $table->dropUnique(['tanggal_kunjungan', 'poli_id', 'urutan_antrean']);
            $table->dropConstrainedForeignId('poli_id');
            $table->dropColumn('urutan_antrean');
        });
        Schema::table('polis', function (Blueprint $table) {
            $table->dropUnique(['kode_antrean']);
            $table->dropColumn('kode_antrean');
        });
    }
};
