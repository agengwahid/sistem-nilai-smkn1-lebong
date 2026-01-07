<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nilai', function (Blueprint $table) {
            $table->foreignId('tahun_ajar_id')
                ->after('mengajar_id')
                ->constrained('tahun_ajar')
                ->cascadeOnDelete();
        });

    }

    public function down(): void
    {
        Schema::table('nilai', function (Blueprint $table) {
            $table->dropForeign(['tahun_ajar_id']);
            $table->dropColumn('tahun_ajar_id');
        });
    }
};
