<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('apoteks', function (Blueprint $table) {
            $table->unsignedInteger('harga_jual')->default(0);
            $table->unsignedInteger('stok_jual')->default(0);
        });
        Schema::create('penjualan_apotek', function (Blueprint $table) {
            $table->id();
            $table->uuid('nomor')->unique();
            $table->foreignId('user_id')->constrained('users');
            $table->json('rincian');
            $table->unsignedBigInteger('total');
            $table->unsignedBigInteger('tunai');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan_apotek');
        Schema::table('apoteks', fn (Blueprint $table) => $table->dropColumn(['harga_jual', 'stok_jual']));
    }
};
