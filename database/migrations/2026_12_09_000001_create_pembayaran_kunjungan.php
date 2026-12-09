<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pembayaran_kunjungan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rekam_medis_id')->unique()->constrained('rekam_medis')->restrictOnDelete();
            $table->foreignId('user_id')->constrained();
            $table->unsignedBigInteger('biaya_pemeriksaan');
            $table->json('rincian_obat');
            $table->decimal('total', 16, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran_kunjungan');
    }
};
