<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('store_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('store_settings', 'admin_email')) {
                $table->string('admin_email', 150)->nullable()->after('wa_admin');
            }
            if (! Schema::hasColumn('store_settings', 'notify_email_enabled')) {
                $table->boolean('notify_email_enabled')->default(true)->after('admin_email');
            }
            if (! Schema::hasColumn('store_settings', 'wa_gateway_enabled')) {
                $table->boolean('wa_gateway_enabled')->default(false)->after('notify_email_enabled');
            }
            if (! Schema::hasColumn('store_settings', 'wa_gateway_url')) {
                $table->string('wa_gateway_url')->default('https://api.fonnte.com/send')->after('wa_gateway_enabled');
            }
            if (! Schema::hasColumn('store_settings', 'wa_gateway_token')) {
                $table->string('wa_gateway_token', 255)->nullable()->after('wa_gateway_url');
            }
            if (! Schema::hasColumn('store_settings', 'notify_buyer_wa')) {
                $table->boolean('notify_buyer_wa')->default(false)->after('wa_gateway_token');
            }
        });
    }

    public function down(): void
    {
        Schema::table('store_settings', function (Blueprint $table) {
            foreach (['admin_email', 'notify_email_enabled', 'wa_gateway_enabled', 'wa_gateway_url', 'wa_gateway_token', 'notify_buyer_wa'] as $col) {
                if (Schema::hasColumn('store_settings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
