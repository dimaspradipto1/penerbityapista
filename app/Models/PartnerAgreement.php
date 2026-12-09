<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartnerAgreement extends Model
{
    public const TYPES = ['MOU', 'MOA', 'IA'];

    public const TYPE_LABELS = [
        'MOU' => 'MoU — Nota Kesepahaman',
        'MOA' => 'MoA — Nota Kesepakatan Kerja Sama',
        'IA' => 'IA — Dokumen Implementasi',
    ];

    protected $fillable = [
        'partner_id',
        'jenis',
        'judul',
        'nomor',
        'deskripsi',
        'tanggal_mulai',
        'tanggal_selesai',
        'file_path',
        'tautan',
        'urutan',
        'aktif',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'aktif' => 'boolean',
    ];

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function getJenisLabelAttribute(): string
    {
        return self::TYPE_LABELS[$this->jenis] ?? $this->jenis;
    }
}
