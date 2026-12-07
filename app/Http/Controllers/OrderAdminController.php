<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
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

        $orders = $query->latest()->paginate(20)->withQueryString();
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
        $ongkir = isset($validated['ongkir']) ? (int) $validated['ongkir'] : $order->ongkir;

        $order->status = $validated['status'];
        $order->ongkir = $ongkir;
        $order->total = $order->subtotal + $ongkir;
        $order->nomor_resi = $validated['nomor_resi'] ?? $order->nomor_resi;
        if (! empty($validated['kurir_ekspedisi'])) {
            $order->kurir_ekspedisi = $validated['kurir_ekspedisi'];
        }

        if (! $wasPaid && $order->isPaidOrCompleted()) {
            $order->paid_at = $order->paid_at ?? now();
            // Kurangi stok & tambah terjual saat pertama kali dikonfirmasi lunas
            foreach ($order->items as $item) {
                if ($item->book_id) {
                    $book = Book::find($item->book_id);
                    if ($book) {
                        $book->increment('terjual', $item->qty);
                        if ($item->format === 'cetak' && $book->stok >= $item->qty) {
                            $book->decrement('stok', $item->qty);
                        }
                    }
                }
            }
        }

        $order->save();

        return redirect()->route('orders.show', $order)->with('success', 'Status pesanan ' . $order->order_code . ' berhasil diperbarui.');
    }

    public function invoice(Order $order)
    {
        $order->load('items.book');

        return view('pages.orders.invoice', compact('order'));
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}
