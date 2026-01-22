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
        Schema::create('kontak', function (Blueprint $table) {
    $table->id();
    $table->foreignId('sekolah_id')
          ->constrained('sekolah')
          ->cascadeOnDelete();

    $table->text('alamat');
    $table->string('email', 100)->nullable();
    $table->string('no_telp', 20)->nullable();
    $table->text('maps_embed')->nullable();
    $table->timestamps();
});

        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kontaks');
    }
};
