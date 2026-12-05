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
            $table->dateTime('called_at', 6)->nullable();
        });
        DB::table('registrasis')->where('status', 'dipanggil')
            ->update(['called_at' => DB::raw('updated_at')]);
    }

    public function down(): void
    {
        Schema::table('registrasis', function (Blueprint $table) {
            $table->dropColumn('called_at');
        });
    }
};
