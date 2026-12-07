<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ikapi_settings', function (Blueprint $table) {
            $table->id();
            $table->string('judul')->default('Tanda Anggota IKAPI');
            $table->string('nomor_anggota')->nullable()->default('No. 014/KEPRI/2024');
            $table->string('nama_penerbit')->nullable()->default('Yayasan Pendidikan Ibnu Sina (YAPISTA)');
            $table->string('masa_berlaku')->nullable()->default('Berlaku s/d 30 November 2026');
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable()->default('uploads/ikapi/tanda-anggota-ikapi.jpg');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ikapi_settings');
    }
};
