<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlurPenerbitan extends Model
{
    use HasFactory;

    protected $fillable = [
        'urutan',
        'judul',
        'deskripsi',
        'icon',
        'is_active',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'is_active' => 'boolean',
    ];
}
