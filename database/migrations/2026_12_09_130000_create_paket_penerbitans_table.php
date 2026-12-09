<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('paket_penerbitans')) {
            Schema::create('paket_penerbitans', function (Blueprint $table) {
                $table->id();
                $table->string('nama_paket', 120);
                $table->string('subjudul', 150)->nullable();
                $table->unsignedInteger('harga')->default(0);
                $table->string('badge', 80)->nullable();
                $table->text('keterangan_cetak')->nullable();
                $table->boolean('termasuk_hki')->default(false);
                $table->json('fasilitas')->nullable();
                $table->boolean('is_featured')->default(false);
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('urutan')->default(1);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_penerbitans');
    }
};
