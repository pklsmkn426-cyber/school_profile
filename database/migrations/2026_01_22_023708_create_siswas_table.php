<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('siswa', function (Blueprint $table) {
    $table->id();
    $table->foreignId('sekolah_id')
          ->constrained('sekolah')
          ->cascadeOnDelete();

    $table->string('nama_siswa', 100);
    $table->string('nis', 20);
    $table->string('kelas', 50);
    $table->string('jurusan', 50)->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};
