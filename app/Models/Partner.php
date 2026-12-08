<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partner extends Model
{
    use \App\Models\Concerns\HasVirtualSlug;

    protected $table = 'partners';

    protected $fillable = [
        'nama',
        'logo',
        'urutan',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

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
