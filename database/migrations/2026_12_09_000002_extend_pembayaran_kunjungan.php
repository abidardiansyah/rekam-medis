<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pembayaran_kunjungan', function (Blueprint $table) {
            $table->string('metode')->nullable();
            $table->decimal('dibayar', 16, 2)->nullable();
            $table->json('biaya_lain')->nullable();
            $table->string('status_obat')->nullable();
            $table->timestamp('diserahkan_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pembayaran_kunjungan', fn (Blueprint $table) =>
            $table->dropColumn(['metode', 'dibayar', 'biaya_lain', 'status_obat', 'diserahkan_at']));
    }
};
