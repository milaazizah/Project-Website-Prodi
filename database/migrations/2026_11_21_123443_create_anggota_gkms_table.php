<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // migration
    public function up(): void
    {
        Schema::create('anggota_gkms', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('jabatan', 50)->default('Anggota');   // Ketua / Sekretaris / Anggota
            $table->string('nip', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('foto')->nullable();
            $table->unsignedSmallInteger('urutan')->default(0);  // makin kecil makin atas
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggota_gkms');
    }
};
