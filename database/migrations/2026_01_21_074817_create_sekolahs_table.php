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
Schema::create('sekolah', function (Blueprint $table) {
    $table->id();
    $table->string('nama_sekolah',150);
    $table->string('npsn',20)->nullable();
    $table->text('alamat');
    $table->string('email',100)->nullable();
    $table->string('no_telp',20)->nullable();
    $table->string('website',100)->nullable();
    $table->string('logo')->nullable();
    $table->string('kepala_sekolah',100)->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sekolahs');
    }
};
