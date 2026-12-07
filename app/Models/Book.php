<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_category_id',
        'judul',
        'slug',
        'subjudul',
        'penulis',
        'afiliasi_penulis',
        'editor',
        'isbn',
        'e_isbn',
        'jenis_buku',
        'bidang_ilmu',
        'tahun_terbit',
        'edisi',
        'bahasa',
        'jumlah_halaman',
        'ukuran_buku',
        'berat_gram',
        'sinopsis',
        'daftar_isi',
        'cover',
        'preview_pdf',
        'ebook_pdf',
        'tersedia_cetak',
        'harga_cetak',
        'harga_diskon_cetak',
        'stok',
        'tersedia_ebook',
        'harga_ebook',
        'status_stok',
        'is_featured',
        'is_bestseller',
        'is_active',
        'link_shopee',
        'link_tokopedia',
        'link_ypread',
        'views',
        'terjual',
    ];

    protected $casts = [
        'tersedia_cetak' => 'boolean',
        'tersedia_ebook' => 'boolean',
        'is_featured' => 'boolean',
        'is_bestseller' => 'boolean',
        'is_active' => 'boolean',
        'tahun_terbit' => 'integer',
        'berat_gram' => 'integer',
        'harga_cetak' => 'integer',
        'harga_diskon_cetak' => 'integer',
        'harga_ebook' => 'integer',
        'stok' => 'integer',
        'views' => 'integer',
        'terjual' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (Book $book) {
            if (empty($book->slug)) {
                $base = Str::slug($book->judul);
                $slug = $base;
                $i = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $book->slug = $slug;
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(BookCategory::class, 'book_category_id');
    }

    public function getCoverUrlAttribute(): string
    {
        if (! empty($this->cover)) {
            if (str_starts_with($this->cover, 'http')) {
                return $this->cover;
            }
            if (file_exists(public_path($this->cover))) {
                return asset($this->cover);
            }
            if (file_exists(storage_path('app/public/' . $this->cover))) {
                return route('book.media', ['path' => $this->cover]);
            }
        }

        return asset('assets/img/logoyapista.png');
    }

    public function getHargaCetakAktifAttribute(): int
    {
        if (! empty($this->harga_diskon_cetak) && $this->harga_diskon_cetak < $this->harga_cetak) {
            return (int) $this->harga_diskon_cetak;
        }

        return (int) $this->harga_cetak;
    }

    public function getPersenDiskonAttribute(): int
    {
        if (! empty($this->harga_diskon_cetak) && $this->harga_cetak > 0 && $this->harga_diskon_cetak < $this->harga_cetak) {
            return (int) round((($this->harga_cetak - $this->harga_diskon_cetak) / $this->harga_cetak) * 100);
        }

        return 0;
    }

    public static function jenisOptions(): array
    {
        return [
            'Buku Ajar',
            'Buku Referensi',
            'Monograf',
            'Book Chapter',
            'Prosiding',
            'Buku Umum & Novel',
        ];
    }

    public static function bidangIlmuOptions(): array
    {
        return [
            'Teknik & Informatika',
            'Ekonomi & Bisnis',
            'Ilmu Kesehatan',
            'Pendidikan & Keguruan',
            'Hukum, Sosial & Humaniora',
            'Agama & Pemikiran Islam',
            'Umum & Sastra',
        ];
    }
}
