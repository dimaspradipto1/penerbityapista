<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class StoreSetting extends Model
{
    use HasFactory;

    private static bool $schemaChecked = false;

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

    public static function ensureSchema(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            if (Schema::hasTable('store_settings')) {
                $missingActive = ! Schema::hasColumn('store_settings', 'ppn_is_active');
                $missingRate = ! Schema::hasColumn('store_settings', 'ppn_rate');
                if ($missingActive || $missingRate) {
                    Schema::table('store_settings', function (Blueprint $table) use ($missingActive, $missingRate) {
                        if ($missingActive) {
                            $table->boolean('ppn_is_active')->default(false);
                        }
                        if ($missingRate) {
                            $table->decimal('ppn_rate', 5, 2)->default(11.00);
                        }
                    });
                }
            }

            if (Schema::hasTable('orders')) {
                $missingOrderCols = [
                    'instansi' => ! Schema::hasColumn('orders', 'instansi'),
                    'provinsi' => ! Schema::hasColumn('orders', 'provinsi'),
                    'expired_at' => ! Schema::hasColumn('orders', 'expired_at'),
                    'stock_deducted' => ! Schema::hasColumn('orders', 'stock_deducted'),
                    'ppn_rate' => ! Schema::hasColumn('orders', 'ppn_rate'),
                    'ppn_amount' => ! Schema::hasColumn('orders', 'ppn_amount'),
                ];
                if (in_array(true, $missingOrderCols, true)) {
                    Schema::table('orders', function (Blueprint $table) use ($missingOrderCols) {
                        if ($missingOrderCols['instansi']) {
                            $table->string('instansi', 150)->nullable();
                        }
                        if ($missingOrderCols['provinsi']) {
                            $table->string('provinsi', 100)->nullable();
                        }
                        if ($missingOrderCols['expired_at']) {
                            $table->timestamp('expired_at')->nullable();
                        }
                        if ($missingOrderCols['stock_deducted']) {
                            $table->boolean('stock_deducted')->default(false);
                        }
                        if ($missingOrderCols['ppn_rate']) {
                            $table->decimal('ppn_rate', 5, 2)->default(0);
                        }
                        if ($missingOrderCols['ppn_amount']) {
                            $table->unsignedInteger('ppn_amount')->default(0);
                        }
                    });
                }
            }
        } catch (\Throwable $e) {
            // Biarkan fallback jika DB read-only
        }
    }

    public static function current(): self
    {
        self::ensureSchema();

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
