<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\StoreSetting;
use Illuminate\Http\Request;

class OrderAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('items');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('order_code', 'like', "%{$q}%")
                    ->orWhere('nama_pembeli', 'like', "%{$q}%")
                    ->orWhere('no_wa', 'like', "%{$q}%");
            });
        }

        $orders = $query->latest()->get();
        $statusLabels = Order::statusLabels();
        $summary = [
            'total_orders' => Order::count(),
            'menunggu' => Order::whereIn('status', ['menunggu_pembayaran', 'menunggu_verifikasi'])->count(),
            'diproses' => Order::whereIn('status', ['diproses', 'dikirim'])->count(),
            'omzet' => Order::whereIn('status', ['diproses', 'dikirim', 'selesai'])->sum('total'),
        ];

        return view('pages.orders.index', compact('orders', 'statusLabels', 'summary'));
    }

    public function show(Order $order)
    {
        $order->load('items.book');
        $statusLabels = Order::statusLabels();

        return view('pages.orders.show', compact('order', 'statusLabels'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:menunggu_pembayaran,menunggu_verifikasi,diproses,dikirim,selesai,dibatalkan',
            'ongkir' => 'nullable|integer|min:0',
            'nomor_resi' => 'nullable|string|max:120',
            'kurir_ekspedisi' => 'nullable|string|max:100',
        ]);

        $wasPaid = $order->isPaidOrCompleted();
        $oldStatus = $order->status;
        $ongkir = isset($validated['ongkir']) ? (int) $validated['ongkir'] : $order->ongkir;

        $order->status = $validated['status'];
        $order->ongkir = $ongkir;
        $order->total = $order->subtotal + (int) $order->ppn_amount + $ongkir;
        $order->nomor_resi = $validated['nomor_resi'] ?? $order->nomor_resi;
        if (! empty($validated['kurir_ekspedisi'])) {
            $order->kurir_ekspedisi = $validated['kurir_ekspedisi'];
        }

        $order->load('items');

        // 1. Jika dibatalkan dan stok pernah dikurangi -> kembalikan stok otomatis (auto-restock)
        if ($order->status === 'dibatalkan' && $oldStatus !== 'dibatalkan') {
            if ($order->stock_deducted) {
                foreach ($order->items as $item) {
                    if ($item->book_id && $item->format === 'cetak') {
                        Book::where('id', $item->book_id)->increment('stok', $item->qty);
                    }
                }
                $order->stock_deducted = false;
            }
            if ($wasPaid) {
                foreach ($order->items as $item) {
                    if ($item->book_id) {
                        $book = Book::find($item->book_id);
                        if ($book) {
                            $book->terjual = max(0, (int) $book->terjual - $item->qty);
                            $book->save();
                        }
                    }
                }
            }
        }

        // 2. Jika diaktifkan kembali dari dibatalkan -> kurangi stok lagi
        if ($oldStatus === 'dibatalkan' && $order->status !== 'dibatalkan' && ! $order->stock_deducted) {
            foreach ($order->items as $item) {
                if ($item->book_id && $item->format === 'cetak') {
                    $book = Book::find($item->book_id);
                    if ($book && $book->stok >= $item->qty) {
                        $book->decrement('stok', $item->qty);
                    }
                }
            }
            $order->stock_deducted = true;
        }

        // 3. Jika baru dikonfirmasi lunas (diproses/dikirim/selesai) -> set paid_at & tambah terjual
        if (! $wasPaid && $order->isPaidOrCompleted()) {
            $order->paid_at = $order->paid_at ?? now();
            foreach ($order->items as $item) {
                if ($item->book_id) {
                    $book = Book::find($item->book_id);
                    if ($book) {
                        $book->increment('terjual', $item->qty);
                        // Fallback bagi pesanan lama sebelum fitur stock_deducted aktif
                        if (! $order->stock_deducted && $item->format === 'cetak' && $book->stok >= $item->qty) {
                            $book->decrement('stok', $item->qty);
                        }
                    }
                }
            }
            $order->stock_deducted = true;
        }

        $order->save();

        return redirect()->route('orders.show', $order)->with('success', 'Status pesanan ' . $order->order_code . ' berhasil diperbarui.');
    }

    public function invoice(Order $order)
    {
        $order->load('items.book');
        $storeSetting = StoreSetting::current();

        return view('pages.orders.invoice', compact('order', 'storeSetting'));
    }

    public function destroy(Order $order)
    {
        // Kembalikan stok jika pesanan belum selesai/dibatalkan dan stok masih tertahan
        if ($order->stock_deducted && ! $order->isPaidOrCompleted()) {
            $order->load('items');
            foreach ($order->items as $item) {
                if ($item->book_id && $item->format === 'cetak') {
                    Book::where('id', $item->book_id)->increment('stok', $item->qty);
                }
            }
        }

        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}
