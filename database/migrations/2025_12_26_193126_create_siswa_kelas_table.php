<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswa_kelas', function (Blueprint $table) {
    $table->id();

    $table->unsignedBigInteger('siswa_id');
    $table->unsignedBigInteger('kelas_id');
    $table->unsignedBigInteger('tahun_ajar_id');

    $table->foreign('siswa_id')
        ->references('id')
        ->on('siswa')
        ->onDelete('cascade');

    $table->foreign('kelas_id')
        ->references('id')
        ->on('kelas')
        ->onDelete('cascade');

    $table->foreign('tahun_ajar_id')
        ->references('id')
        ->on('tahun_ajar')
        ->onDelete('cascade');

    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('siswa_kelas');
    }
};
