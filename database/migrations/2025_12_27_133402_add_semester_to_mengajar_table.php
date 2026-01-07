<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mengajar', function (Blueprint $table) {
            $table->enum('semester',['ganjil','genap'])->after('tahun_ajar_id');
        });
    }

    public function down(): void
    {
        Schema::table('mengajar', function (Blueprint $table) {
            $table->dropColumn('semester');
        });
    }
};
