<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('store_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('store_settings', 'ppn_is_active')) {
                $table->boolean('ppn_is_active')->default(false)->after('local_courier_fee');
            }
            if (! Schema::hasColumn('store_settings', 'ppn_rate')) {
                $table->decimal('ppn_rate', 5, 2)->default(11.00)->after('ppn_is_active');
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'ppn_rate')) {
                $table->decimal('ppn_rate', 5, 2)->default(0)->after('subtotal');
            }
            if (! Schema::hasColumn('orders', 'ppn_amount')) {
                $table->unsignedInteger('ppn_amount')->default(0)->after('ppn_rate');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            foreach (['ppn_rate', 'ppn_amount'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('store_settings', function (Blueprint $table) {
            foreach (['ppn_is_active', 'ppn_rate'] as $col) {
                if (Schema::hasColumn('store_settings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
