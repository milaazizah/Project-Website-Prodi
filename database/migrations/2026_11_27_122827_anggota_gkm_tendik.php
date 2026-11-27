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
        Schema::table('anggota_gkms', function (Blueprint $table) {
            $table->dropForeign(['dosen_id']);
            $table->foreignId('dosen_id')->nullable()->change();
            $table->foreign('dosen_id')->references('id')->on('dosens')->cascadeOnDelete();

            $table->string('nama')->nullable()->after('dosen_id');
            $table->string('keterangan')->nullable()->after('nama');
            $table->string('foto')->nullable()->after('keterangan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('anggota_gkms', function (Blueprint $table) {
            $table->dropColumn(['nama', 'keterangan', 'foto']);
        });
    }
};
