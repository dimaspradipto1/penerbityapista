<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use \App\Models\Concerns\HasVirtualSlug;

    protected $table = 'banners';

    protected $fillable = [
        'judul',
        'url',
        'urutan',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function getImageUrlAttribute(): string
    {
        $path = $this->url ?? $this->gambar ?? '';
        if (empty($path)) {
            return '';
        }
        if (str_starts_with($path, 'http')) {
            return $path;
        }
        if (file_exists(public_path($path))) {
            return asset($path);
        }
        if (file_exists(storage_path('app/public/' . $path))) {
            return route('book.media', ['path' => $path]);
        }

        return asset('storage/' . $path);
    }
}
