<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan', function (Blueprint $table) {
            $table->id();
            $table->string('latar_beranda')->default('default.jpg');
            $table->string('latar_kegiatan')->default('default.jpg');
            $table->string('latar_galeri')->default('default.jpg');
            $table->string('latar_layanan')->default('default.jpg');
            $table->string('latar_profil')->default('default.jpg');
            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diperbarui_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan');
    }
};
