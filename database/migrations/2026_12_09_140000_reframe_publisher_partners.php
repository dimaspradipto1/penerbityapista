<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('partners') && ! Schema::hasColumn('partners', 'kategori')) {
            Schema::table('partners', function (Blueprint $table) {
                $table->string('kategori', 24)->default('jejaring')->after('nama');
            });
        }

        if (Schema::hasTable('breadcrumbs')) {
            DB::table('breadcrumbs')
                ->where('page_key', 'kerjasama')
                ->where('judul', 'Kemitraan & <em>Kerjasama Strategis</em>')
                ->update([
                    'menu_name' => 'Mitra & Jejaring Penerbit',
                    'kategori_menu' => 'Penerbitan',
                    'badge_text' => 'Jejaring Penerbitan',
                    'judul' => 'Mitra & <em>Jejaring Penerbit</em>',
                    'subjudul' => 'Kolaborasi penerbitan, distribusi buku, literasi, dan pengembangan karya bersama mitra, afiliasi, serta platform pendukung.',
                    'breadcrumb_item_2' => 'Penerbitan',
                    'breadcrumb_url_2' => '/kerjasama',
                    'breadcrumb_active' => 'Mitra & Jejaring',
                ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('breadcrumbs')) {
            DB::table('breadcrumbs')
                ->where('page_key', 'kerjasama')
                ->where('judul', 'Mitra & <em>Jejaring Penerbit</em>')
                ->update([
                    'menu_name' => 'Mitra & Kerjasama',
                    'kategori_menu' => 'Informasi & Publikasi',
                    'badge_text' => 'Jejaring Global',
                    'judul' => 'Kemitraan & <em>Kerjasama Strategis</em>',
                    'subjudul' => 'Kolaborasi bersama dunia usaha, industri internasional, instansi pemerintah, dan perguruan tinggi mitra.',
                    'breadcrumb_item_2' => 'Publikasi & Mitra',
                    'breadcrumb_url_2' => '/kerjasama',
                    'breadcrumb_active' => 'Kerjasama Mitra',
                ]);
        }

        if (Schema::hasTable('partners') && Schema::hasColumn('partners', 'kategori')) {
            Schema::table('partners', function (Blueprint $table) {
                $table->dropColumn('kategori');
            });
        }
    }
};
