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
        'alamat_pengiriman',
        'kota',
        'kode_pos',
        'metode_pengiriman',
        'kurir_ekspedisi',
        'ongkir',
        'subtotal',
        'total',
        'catatan',
        'bukti_transfer',
        'status',
        'nomor_resi',
        'paid_at',
    ];

    protected $casts = [
        'ongkir' => 'integer',
        'subtotal' => 'integer',
        'total' => 'integer',
        'paid_at' => 'datetime',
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
        return match ($this->metode_pengiriman) {
            'ambil_kantor' => 'Ambil di Kantor Penerbit (Kampus UIS Batam)',
            'kurir_batam' => 'Kurir Lokal Batam',
            'ekspedisi' => 'Ekspedisi (' . ($this->kurir_ekspedisi ?: 'JNE/J&T/Pos') . ')',
            'digital' => 'Pengiriman Digital (E-Book)',
            default => ucfirst(str_replace('_', ' ', $this->metode_pengiriman)),
        };
    }

    public function isPaidOrCompleted(): bool
    {
        return in_array($this->status, ['diproses', 'dikirim', 'selesai'], true);
    }
}
