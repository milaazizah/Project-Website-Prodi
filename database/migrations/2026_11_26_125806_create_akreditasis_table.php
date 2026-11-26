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
        Schema::create('akreditasis', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('lembaga', 100);
            $table->string('peringkat', 50)->nullable();
            $table->string('nomor_sk')->nullable();
            $table->date('tanggal');
            $table->string('masa_berlaku')->nullable();
            $table->string('file');                        // PDF SK
            $table->boolean('is_aktif')->default(false);   // SK utama
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('akreditasis');
    }
};
