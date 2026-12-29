<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $table->foreignId('lokasi_penyimpanan_id')->nullable()->constrained('lokasi_penyimpanan')->nullOnDelete();
            $table->string('kode', 30)->unique();
            $table->string('nama');
            $table->string('merek')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->unsignedInteger('jumlah_total')->default(0);
            $table->enum('jenis_pencatatan', ['massal', 'per_unit'])->default('massal');
            $table->unsignedInteger('jumlah_rusak')->default(0);
            $table->string('satuan', 20)->default('unit');
            $table->date('tanggal_perolehan')->nullable();
            $table->string('sumber_perolehan')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};