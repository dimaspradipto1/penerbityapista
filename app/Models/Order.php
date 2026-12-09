<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'user_id',
        'nama_pembeli',
        'email_pembeli',
        'no_wa',
        'instansi',
        'alamat_pengiriman',
        'kota',
        'provinsi',
        'kode_pos',
        'metode_pengiriman',
        'kurir_ekspedisi',
        'ongkir',
        'subtotal',
        'ppn_rate',
        'ppn_amount',
        'total',
        'catatan',
        'bukti_transfer',
        'status',
        'nomor_resi',
        'paid_at',
        'expired_at',
        'stock_deducted',
    ];

    protected $casts = [
        'ongkir' => 'integer',
        'subtotal' => 'integer',
        'ppn_rate' => 'float',
        'ppn_amount' => 'integer',
        'total' => 'integer',
        'paid_at' => 'datetime',
        'expired_at' => 'datetime',
        'stock_deducted' => 'boolean',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function statusLabels(): array
    {
        return [
            'menunggu_pembayaran' => ['label' => 'Menunggu Pembayaran', 'badge' => 'warning'],
            'menunggu_verifikasi' => ['label' => 'Menunggu Verifikasi', 'badge' => 'info'],
            'diproses' => ['label' => 'Diproses / Dikemas', 'badge' => 'primary'],
            'dikirim' => ['label' => 'Dikirim', 'badge' => 'secondary'],
            'selesai' => ['label' => 'Selesai', 'badge' => 'success'],
            'dibatalkan' => ['label' => 'Dibatalkan', 'badge' => 'danger'],
        ];
    }

    public function getStatusInfoAttribute(): array
    {
        $map = self::statusLabels();

        return $map[$this->status] ?? ['label' => ucfirst($this->status), 'badge' => 'secondary'];
    }

    public function getMetodePengirimanLabelAttribute(): string
    {
        $store = StoreSetting::current();

        return match ($this->metode_pengiriman) {
            'ambil_kantor' => $store->pickup_label ?: 'Ambil di Kantor Penerbit Yapista Ibnu Sina Batam',
            'kurir_batam' => $store->local_courier_name ?: 'Kurir Lokal Batam',
            'ekspedisi' => 'Ekspedisi Nasional (' . ($this->kurir_ekspedisi ?: 'JNE/J&T/Pos') . ')',
            'digital' => 'Pengiriman Digital (E-Book)',
            default => ucfirst(str_replace('_', ' ', $this->metode_pengiriman)),
        };
    }

    public function getBuktiTransferUrlAttribute(): ?string
    {
        if (! $this->bukti_transfer) {
            return null;
        }
        $clean = ltrim($this->bukti_transfer, '/');
        if (file_exists(public_path($clean))) {
            return asset($clean);
        }

        return route('book.media', ['path' => $clean]);
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->status === 'menunggu_pembayaran'
            && $this->expired_at !== null
            && now()->greaterThan($this->expired_at);
    }

    public function isPaidOrCompleted(): bool
    {
        return in_array($this->status, ['diproses', 'dikirim', 'selesai'], true);
    }

    public function getPpnRateLabelAttribute(): string
    {
        return rtrim(rtrim(number_format((float) $this->ppn_rate, 2, ',', '.'), '0'), ',');
    }
}
