<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PaketPenerbitan extends Model
{
    use HasFactory;

    private static bool $ensured = false;

    protected $fillable = [
        'nama_paket',
        'subjudul',
        'harga',
        'badge',
        'keterangan_cetak',
        'termasuk_hki',
        'fasilitas',
        'is_featured',
        'is_active',
        'urutan',
    ];

    protected $casts = [
        'harga' => 'integer',
        'termasuk_hki' => 'boolean',
        'fasilitas' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'urutan' => 'integer',
    ];

    public static function defaultPackages(): array
    {
        $fasilitasUmum = [
            'ISBN Perpusnas',
            'Terarsip di Perpustakaan Nasional dan Daerah',
            'Similarity Naskah 20%',
            'FREE Full Naskah Buku (Format PDF)',
            'FREE Desain Cover dan Layout Naskah',
            'FREE e-Sertifikat Penulis',
            'FREE Index Google Scholar',
        ];

        return [
            [
                'nama_paket' => 'Paket Standar',
                'subjudul' => 'Naskah Siap Terbit',
                'harga' => 1000000,
                'badge' => 'Ekonomis',
                'keterangan_cetak' => 'Cetak 3 eksemplar untuk penulis jika halaman kurang dari 200, dan 2 eksemplar jika lebih dari 200 halaman.',
                'termasuk_hki' => false,
                'fasilitas' => $fasilitasUmum,
                'is_featured' => false,
                'is_active' => true,
                'urutan' => 1,
            ],
            [
                'nama_paket' => 'Paket Lengkap',
                'subjudul' => 'Naskah Siap Terbit + Pengurusan HKI',
                'harga' => 1300000,
                'badge' => 'Rekomendasi • + HKI',
                'keterangan_cetak' => 'Cetak 3 eksemplar untuk penulis jika halaman kurang dari 200, dan 2 eksemplar jika lebih dari 200 halaman + Pengurusan Sertifikat HKI.',
                'termasuk_hki' => true,
                'fasilitas' => array_merge(['Pengurusan & Sertifikat HKI (Hak Kekayaan Intelektual)'], $fasilitasUmum),
                'is_featured' => true,
                'is_active' => true,
                'urutan' => 2,
            ],
        ];
    }

    public static function ensureReady(): void
    {
        if (self::$ensured) {
            return;
        }
        self::$ensured = true;

        try {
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

            if (self::count() === 0) {
                foreach (self::defaultPackages() as $pkg) {
                    self::create($pkg);
                }
            }
        } catch (\Throwable $e) {
            // Abaikan jika DB read-only
        }
    }

    public function getFasilitasListAttribute(): array
    {
        if (is_array($this->fasilitas)) {
            return array_values(array_filter(array_map('trim', $this->fasilitas)));
        }

        return [];
    }
}
