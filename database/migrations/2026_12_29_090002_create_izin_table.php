<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('izin', function (Blueprint $table) {
            $table->id();
            $table->string('modul');
            $table->string('aksi');
            $table->timestamps();
            $table->unique(['modul', 'aksi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('izin');
    }
};