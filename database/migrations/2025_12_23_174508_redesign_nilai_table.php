<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('nilai', function (Blueprint $table) {

            // 1️⃣ hapus kolom lama
            if (Schema::hasColumn('nilai', 'nilai_tugas')) {
                $table->dropColumn('nilai_tugas');
            }

            if (Schema::hasColumn('nilai', 'nilai_uts')) {
                $table->dropColumn('nilai_uts');
            }

            if (Schema::hasColumn('nilai', 'nilai_uas')) {
                $table->dropColumn('nilai_uas');
            }

            // 2️⃣ kolom baru
            $table->foreignId('materi_id')
                  ->nullable()
                  ->after('mengajar_id')
                  ->constrained('materi')
                  ->nullOnDelete();

            $table->enum('jenis_nilai', ['tugas', 'uh', 'uts', 'uas'])
                  ->after('materi_id');

            $table->integer('nilai')
                  ->after('jenis_nilai');
        });
    }

    public function down(): void
    {
        Schema::table('nilai', function (Blueprint $table) {

            // rollback kolom baru
            $table->dropForeign(['materi_id']);
            $table->dropColumn(['materi_id', 'jenis_nilai', 'nilai']);

            // kembalikan kolom lama
            $table->integer('nilai_tugas')->nullable();
            $table->integer('nilai_uts')->nullable();
            $table->integer('nilai_uas')->nullable();
        });
    }
};
