<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alur_penerbitans', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('urutan')->default(1);
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('icon')->default('bi-pencil-square');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alur_penerbitans');
    }
};
