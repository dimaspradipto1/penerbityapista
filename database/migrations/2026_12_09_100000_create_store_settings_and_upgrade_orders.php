<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('store_settings')) {
            Schema::create('store_settings', function (Blueprint $table) {
                $table->id();
                $table->string('store_name')->default('Penerbit Yapista Ibnu Sina');
                $table->string('wa_admin', 30)->nullable();
                $table->string('bank_name')->default('Bank Syariah Indonesia (BSI)');
                $table->string('bank_account_number', 60)->default('7123456789');
                $table->string('bank_account_name')->default('Yayasan Pendidikan Ibnu Sina Batam');
                $table->string('bank_2_name')->nullable();
                $table->string('bank_2_account_number', 60)->nullable();
                $table->string('bank_2_account_name')->nullable();
                $table->string('qris_image')->nullable();
                $table->string('pickup_label')->default('Ambil di Kantor Penerbit Yapista Ibnu Sina Batam');
                $table->string('pickup_address')->default('Jl. Teuku Umar, Lubuk Baja, Kota Batam, Kepulauan Riau');
                $table->string('local_courier_name')->default('Kurir Lokal Batam');
                $table->unsignedInteger('local_courier_fee')->default(15000);
                $table->unsignedSmallInteger('payment_deadline_hours')->default(24);
                $table->unsignedSmallInteger('wholesale_min_qty')->default(20);
                $table->string('wholesale_note')->default('Butuh pembelian >20 eksemplar untuk kelas, prodi, atau perpustakaan? Hubungi Admin untuk penawaran khusus.');
                $table->timestamps();
            });
        }

        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'instansi')) {
                $table->string('instansi', 150)->nullable()->after('no_wa');
            }
            if (! Schema::hasColumn('orders', 'provinsi')) {
                $table->string('provinsi', 100)->nullable()->after('kota');
            }
            if (! Schema::hasColumn('orders', 'expired_at')) {
                $table->timestamp('expired_at')->nullable()->after('paid_at');
            }
            if (! Schema::hasColumn('orders', 'stock_deducted')) {
                $table->boolean('stock_deducted')->default(false)->after('expired_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            foreach (['instansi', 'provinsi', 'expired_at', 'stock_deducted'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::dropIfExists('store_settings');
    }
};
