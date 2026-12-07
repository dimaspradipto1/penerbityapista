<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IkapiSetting extends Model
{
    protected $fillable = [
        'judul',
        'nomor_anggota',
        'nama_penerbit',
        'masa_berlaku',
        'deskripsi',
        'gambar',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function current(): self
    {
        return static::firstOrCreate(
            ['id' => 1],
            [
                'judul' => 'Tanda Anggota IKAPI',
                'nomor_anggota' => 'No. 014/KEPRI/2024',
                'nama_penerbit' => 'Yayasan Pendidikan Ibnu Sina (YAPISTA)',
                'masa_berlaku' => 'Berlaku s/d 30 November 2026',
                'deskripsi' => 'Penerbit Yapista Ibnu Sina merupakan anggota resmi Ikatan Penerbit Indonesia (IKAPI) Pengurus Daerah Kepulauan Riau.',
                'gambar' => 'uploads/ikapi/tanda-anggota-ikapi.jpg',
                'is_active' => true,
            ]
        );
    }

    public function getGambarUrlAttribute(): ?string
    {
        if (empty($this->gambar)) {
            return null;
        }
        if (str_starts_with($this->gambar, 'http')) {
            return $this->gambar;
        }
        if (file_exists(public_path($this->gambar))) {
            return asset($this->gambar);
        }
        if (file_exists(storage_path('app/public/' . $this->gambar))) {
            return route('book.media', ['path' => $this->gambar]);
        }

        return null;
    }
}
