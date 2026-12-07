<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon')->nullable()->default('bi-book');
            $table->text('description')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_category_id')->nullable()->constrained('book_categories')->nullOnDelete();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('subjudul')->nullable();
            $table->string('penulis');
            $table->string('afiliasi_penulis')->nullable();
            $table->string('editor')->nullable();
            $table->string('isbn')->nullable()->index();
            $table->string('e_isbn')->nullable();
            $table->string('jenis_buku')->default('Buku Referensi');
            $table->string('bidang_ilmu')->nullable()->index();
            $table->unsignedSmallInteger('tahun_terbit')->nullable();
            $table->string('edisi')->nullable()->default('Cetakan I');
            $table->string('bahasa')->default('Indonesia');
            $table->string('jumlah_halaman')->nullable();
            $table->string('ukuran_buku')->nullable()->default('15.5 x 23 cm (Unesco)');
            $table->unsignedInteger('berat_gram')->default(300);
            $table->longText('sinopsis')->nullable();
            $table->longText('daftar_isi')->nullable();
            $table->string('cover')->nullable();
            $table->string('preview_pdf')->nullable();
            $table->string('ebook_pdf')->nullable();
            $table->boolean('tersedia_cetak')->default(true);
            $table->unsignedBigInteger('harga_cetak')->default(0);
            $table->unsignedBigInteger('harga_diskon_cetak')->nullable();
            $table->unsignedInteger('stok')->default(10);
            $table->boolean('tersedia_ebook')->default(false);
            $table->unsignedBigInteger('harga_ebook')->nullable();
            $table->string('status_stok')->default('ready'); // ready, preorder, habis
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_bestseller')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('link_shopee')->nullable();
            $table->string('link_tokopedia')->nullable();
            $table->string('link_ypread')->nullable();
            $table->unsignedBigInteger('views')->default(0);
            $table->unsignedInteger('terjual')->default(0);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_pembeli');
            $table->string('email_pembeli')->nullable();
            $table->string('no_wa');
            $table->text('alamat_pengiriman')->nullable();
            $table->string('kota')->nullable();
            $table->string('kode_pos')->nullable();
            $table->string('metode_pengiriman')->default('ambil_kantor'); // ambil_kantor, kurir_batam, ekspedisi, digital
            $table->string('kurir_ekspedisi')->nullable();
            $table->unsignedBigInteger('ongkir')->default(0);
            $table->unsignedBigInteger('subtotal')->default(0);
            $table->unsignedBigInteger('total')->default(0);
            $table->text('catatan')->nullable();
            $table->string('bukti_transfer')->nullable();
            $table->string('status')->default('menunggu_pembayaran'); // menunggu_pembayaran, menunggu_verifikasi, diproses, dikirim, selesai, dibatalkan
            $table->string('nomor_resi')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('book_id')->nullable()->constrained('books')->nullOnDelete();
            $table->string('judul_buku');
            $table->string('format')->default('cetak'); // cetak, ebook
            $table->unsignedBigInteger('harga')->default(0);
            $table->unsignedInteger('qty')->default(1);
            $table->unsignedBigInteger('subtotal')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('books');
        Schema::dropIfExists('book_categories');
    }
};
