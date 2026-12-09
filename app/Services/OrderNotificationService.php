<?php

namespace App\Services;

use App\Models\Contact;
use App\Models\Order;
use App\Models\StoreSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderNotificationService
{
    public function notifyNewOrder(Order $order, StoreSetting $store, string $adminWaNumber): void
    {
        $order->loadMissing('items');

        $adminMessage = $this->buildAdminOrderMessage($order, $store, false);

        // 1. Notifikasi WhatsApp Otomatis ke Admin (jika WA Gateway aktif & token diisi)
        if ($store->wa_gateway_enabled && ! empty($store->wa_gateway_token)) {
            $this->sendViaGateway($store, $adminWaNumber, $adminMessage);

            // Opsional: kirim juga notifikasi otomatis ke WA Pembeli
            if ($store->notify_buyer_wa && ! empty($order->no_wa)) {
                $buyerWa = $this->normalizeWa($order->no_wa);
                $buyerMessage = $this->buildBuyerOrderMessage($order, $store);
                $this->sendViaGateway($store, $buyerWa, $buyerMessage);
            }
        }

        // 2. Notifikasi Email Otomatis ke Admin (jika aktif & email tersedia)
        if ($store->notify_email_enabled) {
            $this->sendAdminEmail(
                $store,
                'Pesanan Baru ' . $order->order_code . ' — ' . $store->store_name,
                $adminMessage
            );
        }
    }

    public function notifyProofUploaded(Order $order, StoreSetting $store, string $adminWaNumber): void
    {
        $order->loadMissing('items');

        $adminMessage = $this->buildAdminOrderMessage($order, $store, true);

        if ($store->wa_gateway_enabled && ! empty($store->wa_gateway_token)) {
            $this->sendViaGateway($store, $adminWaNumber, $adminMessage);
        }

        if ($store->notify_email_enabled) {
            $this->sendAdminEmail(
                $store,
                'Bukti Transfer Diunggah: ' . $order->order_code . ' — ' . $store->store_name,
                $adminMessage
            );
        }
    }

    public function sendTestWa(StoreSetting $store, string $targetWa): array
    {
        if (empty($store->wa_gateway_token)) {
            return ['ok' => false, 'message' => 'API Token WhatsApp Gateway belum diisi.'];
        }

        $msg = "✅ *Tes Notifikasi WhatsApp Berhasil!*\n\n"
            . "Sistem notifikasi pesanan *{$store->store_name}* sudah terhubung dengan WhatsApp Gateway.\n"
            . 'Waktu tes: ' . now()->format('d M Y, H:i') . ' WIB';

        return $this->sendViaGateway($store, $this->normalizeWa($targetWa), $msg);
    }

    private function sendViaGateway(StoreSetting $store, string $target, string $message): array
    {
        $url = trim((string) ($store->wa_gateway_url ?: 'https://api.fonnte.com/send'));
        $token = trim((string) $store->wa_gateway_token);

        try {
            $response = Http::timeout(5)
                ->withHeaders(['Authorization' => $token])
                ->asForm()
                ->post($url, [
                    'target' => $target,
                    'message' => $message,
                    'countryCode' => '62',
                ]);

            if ($response->successful()) {
                return ['ok' => true, 'message' => 'Pesan tes berhasil dikirim ke ' . $target];
            }

            Log::warning('WA Gateway non-2xx response', ['status' => $response->status(), 'body' => $response->body()]);

            return ['ok' => false, 'message' => 'Gateway merespons HTTP ' . $response->status()];
        } catch (\Throwable $e) {
            Log::warning('WA Gateway error: ' . $e->getMessage());

            return ['ok' => false, 'message' => 'Gagal menghubungi gateway: ' . $e->getMessage()];
        }
    }

    private function sendAdminEmail(StoreSetting $store, string $subject, string $plainText): void
    {
        $email = trim((string) ($store->admin_email ?: Contact::first()?->email ?: config('mail.from.address')));
        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        try {
            Mail::raw($plainText, function ($mail) use ($email, $subject) {
                $mail->to($email)->subject($subject);
            });
        } catch (\Throwable $e) {
            Log::warning('Order admin email failed: ' . $e->getMessage());
        }
    }

    private function buildAdminOrderMessage(Order $order, StoreSetting $store, bool $isProof): string
    {
        $header = $isProof
            ? "🧾 *BUKTI TRANSFER DIUNGGAH — {$store->store_name}*"
            : "🛒 *PESANAN BUKU BARU — {$store->store_name}*";

        $lines = [
            $header,
            '',
            '*Kode Pesanan:* ' . $order->order_code,
            '*Pembeli:* ' . $order->nama_pembeli,
            '*No. WA:* ' . $order->no_wa,
        ];
        if ($order->instansi) {
            $lines[] = '*Instansi/Prodi:* ' . $order->instansi;
        }
        $lines[] = '*Pengiriman:* ' . $order->metode_pengiriman_label;
        if ($order->alamat_pengiriman) {
            $addr = implode(', ', array_filter([$order->alamat_pengiriman, $order->kota, $order->provinsi, $order->kode_pos]));
            $lines[] = '*Alamat:* ' . $addr;
        }
        $lines[] = '';
        $lines[] = '*Rincian Buku:*';
        foreach ($order->items as $idx => $item) {
            $fmt = $item->format === 'ebook' ? 'E-Book' : 'Cetak';
            $lines[] = ($idx + 1) . '. ' . $item->judul_buku . " ({$fmt}) x{$item->qty} — Rp " . number_format($item->subtotal, 0, ',', '.');
        }
        $lines[] = '';
        $lines[] = '*Subtotal:* Rp ' . number_format($order->subtotal, 0, ',', '.');
        if ($order->ppn_amount > 0) {
            $lines[] = '*PPN (' . $order->ppn_rate_label . '%):* Rp ' . number_format($order->ppn_amount, 0, ',', '.');
        }
        if ($order->ongkir > 0) {
            $lines[] = '*Ongkir:* Rp ' . number_format($order->ongkir, 0, ',', '.');
        } elseif ($order->metode_pengiriman === 'ekspedisi') {
            $lines[] = '*Ongkir:* Perlu dihitung & dikonfirmasi admin';
        }
        $lines[] = '*TOTAL:* Rp ' . number_format($order->total, 0, ',', '.');
        if ($order->catatan) {
            $lines[] = '*Catatan:* ' . $order->catatan;
        }
        $lines[] = '';
        $lines[] = 'Kelola pesanan di Admin: ' . route('orders.show', $order);

        return implode("\n", $lines);
    }

    private function buildBuyerOrderMessage(Order $order, StoreSetting $store): string
    {
        $lines = [
            "Halo *{$order->nama_pembeli}*,",
            "Terima kasih telah memesan buku di *{$store->store_name}*.",
            '',
            '*Kode Pesanan:* ' . $order->order_code,
            '*Total Pembayaran:* Rp ' . number_format($order->total, 0, ',', '.'),
            '',
            '*Rekening Pembayaran Resmi:*',
            "{$store->bank_name} — {$store->bank_account_number} a.n. {$store->bank_account_name}",
        ];
        if ($store->bank_2_name && $store->bank_2_account_number) {
            $lines[] = "{$store->bank_2_name} — {$store->bank_2_account_number} a.n. " . ($store->bank_2_account_name ?: $store->bank_account_name);
        }
        $lines[] = '';
        $lines[] = 'Cek status & upload bukti transfer: ' . route('homepage.pesanan.show', $order->order_code);

        return implode("\n", $lines);
    }

    private function normalizeWa(string $raw): string
    {
        $clean = preg_replace('/[^0-9]/', '', $raw);
        if (str_starts_with($clean, '0')) {
            return '62' . substr($clean, 1);
        }
        if (str_starts_with($clean, '8')) {
            return '62' . $clean;
        }

        return $clean;
    }
}
