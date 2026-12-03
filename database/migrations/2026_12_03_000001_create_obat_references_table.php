<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obat_references', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['kategori', 'satuan', 'golongan']);
            $table->string('name', 100);
            $table->string('description')->nullable();
            $table->timestamps();

            $table->unique(['type', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obat_references');
    }
};
