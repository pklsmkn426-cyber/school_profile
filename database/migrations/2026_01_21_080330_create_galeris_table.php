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
      Schema::create('galeri', function (Blueprint $table) {
    $table->id();
    $table->foreignId('sekolah_id')
          ->constrained('sekolah')
          ->cascadeOnDelete();

    $table->string('judul', 200);
    $table->string('kategori', 50)->nullable();
    $table->string('file_media');
    $table->string('tipe_media', 10);
    $table->date('tanggal_upload');
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galeris');
    }
};
