<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('peran_id')->nullable()->constrained('peran')->nullOnDelete();
            $table->enum('jenis_pengguna', ['mahasiswa', 'dosen', 'tendik', 'organisasi'])->default('mahasiswa');
            $table->string('nomor_identitas')->nullable()->unique();
            $table->string('no_telepon', 20)->nullable();
            $table->string('unit')->nullable();
            $table->string('fakultas')->nullable();
            $table->string('program_studi')->nullable();
            $table->enum('status', ['menunggu_verifikasi', 'aktif', 'ditolak', 'nonaktif'])->default('menunggu_verifikasi');
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diverifikasi_pada')->nullable();
            $table->text('alasan_penolakan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('peran_id');
            $table->dropConstrainedForeignId('diverifikasi_oleh');
            $table->dropUnique(['nomor_identitas']);
            $table->dropColumn(['jenis_pengguna', 'nomor_identitas', 'no_telepon', 'unit', 'fakultas',
                'program_studi', 'status', 'diverifikasi_pada', 'alasan_penolakan']);
        });
    }
};