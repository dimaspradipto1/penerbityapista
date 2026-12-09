<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class StoreSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_name',
        'wa_admin',
        'bank_name',
        'bank_account_number',
        'bank_account_name',
        'bank_2_name',
        'bank_2_account_number',
        'bank_2_account_name',
        'qris_image',
        'pickup_label',
        'pickup_address',
        'local_courier_name',
        'local_courier_fee',
        'ppn_is_active',
        'ppn_rate',
        'payment_deadline_hours',
        'wholesale_min_qty',
        'wholesale_note',
    ];

    protected $casts = [
        'local_courier_fee' => 'integer',
        'ppn_is_active' => 'boolean',
        'ppn_rate' => 'float',
        'payment_deadline_hours' => 'integer',
        'wholesale_min_qty' => 'integer',
    ];

    public static function current(): self
    {
        if (! Schema::hasTable('store_settings')) {
            return new self([
                'store_name' => 'Penerbit Yapista Ibnu Sina',
                'bank_name' => 'Bank Syariah Indonesia (BSI)',
                'bank_account_number' => '7123456789',
                'bank_account_name' => 'Yayasan Pendidikan Ibnu Sina Batam',
                'pickup_label' => 'Ambil di Kantor Penerbit Yapista Ibnu Sina Batam',
                'pickup_address' => 'Jl. Teuku Umar, Lubuk Baja, Kota Batam, Kepulauan Riau',
                'local_courier_name' => 'Kurir Lokal Batam',
                'local_courier_fee' => 15000,
                'ppn_is_active' => false,
                'ppn_rate' => 11.0,
                'payment_deadline_hours' => 24,
                'wholesale_min_qty' => 20,
                'wholesale_note' => 'Butuh pembelian >20 eksemplar untuk kelas, prodi, atau perpustakaan? Hubungi Admin untuk penawaran khusus.',
            ]);
        }

        return self::first() ?? self::create([]);
    }

    public function getQrisUrlAttribute(): ?string
    {
        if (! $this->qris_image) {
            return null;
        }

        if (str_starts_with($this->qris_image, 'http://') || str_starts_with($this->qris_image, 'https://')) {
            return $this->qris_image;
        }

        $clean = ltrim($this->qris_image, '/');
        if (file_exists(public_path($clean))) {
            return asset($clean) . '?v=' . filemtime(public_path($clean));
        }

        return route('book.media', ['path' => $clean]);
    }

    public function calculatePpn(int $subtotal): int
    {
        if (! $this->ppn_is_active || (float) $this->ppn_rate <= 0) {
            return 0;
        }

        return (int) round($subtotal * ((float) $this->ppn_rate / 100));
    }

    public function getPpnRateLabelAttribute(): string
    {
        return rtrim(rtrim(number_format((float) $this->ppn_rate, 2, ',', '.'), '0'), ',');
    }
}
