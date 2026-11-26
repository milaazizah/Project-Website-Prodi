<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Data lama (nama, foto, dst.) tidak bisa dipetakan otomatis ke dosen, jadi dikosongkan
        DB::table('anggota_gkms')->truncate();

        Schema::table('anggota_gkms', function (Blueprint $table) {
            $table->dropColumn(['nama', 'nip', 'email', 'foto']);
            $table->foreignId('dosen_id')->unique()->after('id')->constrained('dosens')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('anggota_gkms', function (Blueprint $table) {
            $table->dropConstrainedForeignId('dosen_id');
            $table->string('nama')->default('');
            $table->string('nip', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('foto')->nullable();
        });
    }
};
