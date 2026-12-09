<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partner extends Model
{
    use \App\Models\Concerns\HasVirtualSlug;

    public const CATEGORIES = [
        'mitra' => 'Mitra Kerja Sama',
        'afiliasi' => 'Afiliasi & Keanggotaan',
        'platform' => 'Layanan & Platform',
        'jejaring' => 'Jejaring Penerbit',
    ];

    public const CATEGORY_ICONS = [
        'mitra' => 'bi-buildings',
        'afiliasi' => 'bi-award',
        'platform' => 'bi-grid-1x2',
        'jejaring' => 'bi-diagram-3',
    ];

    protected $table = 'partners';

    protected $fillable = [
        'nama',
        'kategori',
        'logo',
        'urutan',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function getKategoriLabelAttribute(): string
    {
        return self::CATEGORIES[$this->kategori] ?? self::CATEGORIES['jejaring'];
    }

    public function getKategoriIconAttribute(): string
    {
        return self::CATEGORY_ICONS[$this->kategori] ?? self::CATEGORY_ICONS['jejaring'];
    }

    public function agreements(): HasMany
    {
        return $this->hasMany(PartnerAgreement::class);
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (empty($this->logo)) {
            return null;
        }
        if (str_starts_with($this->logo, 'http')) {
            return $this->logo;
        }
        if (file_exists(public_path($this->logo))) {
            return asset($this->logo);
        }
        if (file_exists(storage_path('app/public/' . $this->logo))) {
            return route('book.media', ['path' => $this->logo]);
        }

        return asset('storage/' . $this->logo);
    }
}
