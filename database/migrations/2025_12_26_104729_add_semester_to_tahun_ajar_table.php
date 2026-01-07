<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // database/migrations/xxxx_add_semester_aktif_to_tahun_ajar_table.php
        Schema::table('tahun_ajar', function (Blueprint $table) {
            $table->enum('semester_aktif', ['ganjil','genap'])
                ->default('ganjil')
                ->after('tahun');
        });

    }
    public function down(): void
    {
        Schema::table('tahun_ajar', function (Blueprint $table) {
            $table->dropColumn('semester_aktif');
        });
    }
};
