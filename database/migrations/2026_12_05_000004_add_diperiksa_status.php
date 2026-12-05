<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrasis', function (Blueprint $table) {
            $table->enum('status', ['menunggu', 'dipanggil', 'diperiksa', 'selesai', 'batal'])->default('menunggu')->change();
        });
    }

    public function down(): void
    {
        DB::table('registrasis')->where('status', 'diperiksa')->update(['status' => 'dipanggil']);
        Schema::table('registrasis', function (Blueprint $table) {
            $table->enum('status', ['menunggu', 'dipanggil', 'selesai', 'batal'])->default('menunggu')->change();
        });
    }
};
