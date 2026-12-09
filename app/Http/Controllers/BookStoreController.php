<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCategory;
use App\Models\Contact;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StoreSetting;
use App\Services\OrderNotificationService;
use App\Support\WaAdminConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookStoreController extends Controller
{
    public function katalog(Request $request)
    {
        $query = Book::with('category')->where('is_active', true);

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('subjudul', 'like', "%{$q}%")
                    ->orWhere('penulis', 'like', "%{$q}%")
                    ->orWhere('isbn', 'like', "%{$q}%");
            });
        }

        if ($request->filled('kategori')) {
            $slug = $request->kategori;
            $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
        }

        if ($request->filled('bidang')) {
            $query->where('bidang_ilmu', $request->bidang);
        }

        if ($request->filled('format')) {
            if ($request->format === 'ebook') {
                $query->where('tersedia_ebook', true);
            } elseif ($request->format === 'cetak') {
                $query->where('tersedia_cetak', true);
            }
        }

        switch ($request->get('sort', 'terbaru')) {
            case 'terlaris':
                $query->orderByDesc('terjual')->orderByDesc('id');
                break;
            case 'termurah':
                $query->orderByRaw('COALESCE(harga_diskon_cetak, harga_cetak) ASC');
                break;
            case 'termahal':
                $query->orderByRaw('COALESCE(harga_diskon_cetak, harga_cetak) DESC');
                break;
            default:
                $query->orderByDesc('tahun_terbit')->orderByDesc('id');
                break;
        }

        $books = $query->paginate(12)->withQueryString();
        $categories = BookCategory::where('is_active', true)
            ->withCount(['books' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('urutan')
            ->orderBy('name')
            ->get();
        $bidangList = Book::where('is_active', true)
            ->whereNotNull('bidang_ilmu')
            ->distinct()
            ->pluck('bidang_ilmu');

        return view('layouts.frontend.katalog', compact('books', 'categories', 'bidangList'));
    }

    public function detail(string $slug)
    {
        $book = Book::with('category')->where('slug', $slug)->where('is_active', true)->firstOrFail();
        $book->increment('views');

        $relatedBooks = Book::where('is_active', true)
            ->where('id', '!=', $book->id)
            ->where(function ($q) use ($book) {
                $q->where('book_category_id', $book->book_category_id)
                    ->orWhere('bidang_ilmu', $book->bidang_ilmu);
            })
            ->latest()
            ->take(4)
            ->get();

        $waNumber = $this->resolveAdminWaNumber();

        return view('layouts.frontend.buku-detail', compact('book', 'relatedBooks', 'waNumber'));
    }

    public function cart()
    {
        $cart = $this->getCartItems();
        $storeSetting = StoreSetting::current();
        $waNumber = $this->resolveAdminWaNumber();
        $wholesaleWaUrl = 'https://wa.me/' . $waNumber . '?text=' . urlencode(
            'Halo Admin ' . $storeSetting->store_name . ', saya ingin menanyakan pemesanan buku kolektif/grosir (>=' . $storeSetting->wholesale_min_qty . ' eksemplar) untuk kebutuhan kelas/prodi/perpustakaan.'
        );

        return view('layouts.frontend.cart', [
            'cartItems' => $cart['items'],
            'subtotal' => $cart['subtotal'],
            'hasPhysical' => $cart['hasPhysical'],
            'storeSetting' => $storeSetting,
            'wholesaleWaUrl' => $wholesaleWaUrl,
        ]);
    }

    public function addToCart(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'format' => 'required|in:cetak,ebook',
            'qty' => 'nullable|integer|min:1|max:50',
        ]);

        $book = Book::where('id', $validated['book_id'])->where('is_active', true)->firstOrFail();
        $format = $validated['format'];
        $qty = $format === 'ebook' ? 1 : (int) ($validated['qty'] ?? 1);

        if ($format === 'ebook' && ! $book->tersedia_ebook) {
            return back()->with('error', 'Format E-Book belum tersedia untuk buku ini.');
        }
        if ($format === 'cetak' && ! $book->tersedia_cetak) {
            return back()->with('error', 'Format Cetak belum tersedia untuk buku ini.');
        }
        if ($format === 'cetak' && (int) $book->stok <= 0) {
            return back()->with('error', 'Maaf, stok buku cetak "' . $book->judul . '" sedang habis.');
        }

        $cart = session()->get('book_cart', []);
        $key = $book->id . ':' . $format;

        $maxPhysical = max(1, min(50, (int) $book->stok));
        if (isset($cart[$key])) {
            $cart[$key]['qty'] = $format === 'ebook' ? 1 : min($maxPhysical, $cart[$key]['qty'] + $qty);
        } else {
            $cart[$key] = [
                'book_id' => $book->id,
                'format' => $format,
                'qty' => $format === 'ebook' ? 1 : min($maxPhysical, $qty),
            ];
        }

        session()->put('book_cart', $cart);

        if ($request->boolean('buy_now')) {
            return redirect()->route('homepage.checkout');
        }

        return redirect()->route('homepage.cart')->with('success', '"' . $book->judul . '" berhasil ditambahkan ke keranjang.');
    }

    public function updateCart(Request $request)
    {
        $cart = session()->get('book_cart', []);
        $key = $request->input('key');

        if ($request->input('action') === 'remove' && isset($cart[$key])) {
            unset($cart[$key]);
            session()->put('book_cart', $cart);

            return redirect()->route('homepage.cart')->with('success', 'Item dihapus dari keranjang.');
        }

        if ($request->input('action') === 'clear') {
            session()->forget('book_cart');

            return redirect()->route('homepage.cart')->with('success', 'Keranjang berhasil dikosongkan.');
        }

        if (isset($cart[$key])) {
            $book = Book::find($cart[$key]['book_id']);
            $maxAllowed = ($book && $cart[$key]['format'] === 'cetak') ? max(1, min(50, (int) $book->stok)) : 50;
            $qty = max(1, min($maxAllowed, (int) $request->input('qty', 1)));
            $cart[$key]['qty'] = $cart[$key]['format'] === 'ebook' ? 1 : $qty;
            session()->put('book_cart', $cart);
        }

        return redirect()->route('homepage.cart')->with('success', 'Keranjang diperbarui.');
    }

    public function checkout()
    {
        $cart = $this->getCartItems();
        if (empty($cart['items'])) {
            return redirect()->route('homepage.katalog')->with('error', 'Keranjang Anda masih kosong. Silakan pilih buku terlebih dahulu.');
        }

        $storeSetting = StoreSetting::current();
        $waNumber = $this->resolveAdminWaNumber();
        $wholesaleWaUrl = 'https://wa.me/' . $waNumber . '?text=' . urlencode(
            'Halo Admin ' . $storeSetting->store_name . ', saya ingin menanyakan pemesanan buku kolektif/grosir (>=' . $storeSetting->wholesale_min_qty . ' eksemplar).'
        );

        return view('layouts.frontend.checkout', [
            'cartItems' => $cart['items'],
            'subtotal' => $cart['subtotal'],
            'hasPhysical' => $cart['hasPhysical'],
            'totalWeight' => $cart['totalWeight'],
            'storeSetting' => $storeSetting,
            'wholesaleWaUrl' => $wholesaleWaUrl,
        ]);
    }

    public function placeOrder(Request $request)
    {
        $cart = $this->getCartItems();
        if (empty($cart['items'])) {
            return redirect()->route('homepage.katalog')->with('error', 'Keranjang Anda kosong.');
        }

        $storeSetting = StoreSetting::current();

        $rules = [
            'nama_pembeli' => 'required|string|max:120',
            'email_pembeli' => 'nullable|email|max:120',
            'no_wa' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{9,22}$/'],
            'instansi' => 'nullable|string|max:150',
            'catatan' => 'nullable|string|max:500',
        ];

        if ($cart['hasPhysical']) {
            $rules['metode_pengiriman'] = 'required|in:ambil_kantor,kurir_batam,ekspedisi';
            $rules['alamat_pengiriman'] = 'required_if:metode_pengiriman,kurir_batam,ekspedisi|nullable|string|max:500';
            $rules['kota'] = 'required_if:metode_pengiriman,ekspedisi|nullable|string|max:100';
            $rules['provinsi'] = 'required_if:metode_pengiriman,ekspedisi|nullable|string|max:100';
            $rules['kode_pos'] = 'nullable|string|max:15';
            $rules['kurir_ekspedisi'] = 'nullable|string|max:80';
        }

        $validated = $request->validate($rules, [
            'no_wa.regex' => 'Format Nomor WhatsApp tidak valid. Gunakan angka seperti 081234567890.',
            'alamat_pengiriman.required_if' => 'Alamat lengkap wajib diisi untuk pengiriman Kurir atau Ekspedisi.',
            'kota.required_if' => 'Kota / Kabupaten wajib diisi untuk pengiriman Ekspedisi Nasional.',
            'provinsi.required_if' => 'Provinsi wajib diisi untuk pengiriman Ekspedisi Nasional.',
        ]);

        // Validasi stok real-time sebelum membuat pesanan
        foreach ($cart['items'] as $item) {
            if ($item['format'] === 'cetak' && (int) $item['book']->stok < $item['qty']) {
                return back()->withInput()->with('error', 'Stok buku "' . $item['book']->judul . '" tersisa ' . (int) $item['book']->stok . ' eksemplar. Mohon sesuaikan jumlah pesanan.');
            }
        }

        $cleanWa = preg_replace('/[^0-9]/', '', $validated['no_wa']);
        if (str_starts_with($cleanWa, '62')) {
            $formattedWa = '0' . substr($cleanWa, 2);
        } elseif (str_starts_with($cleanWa, '8')) {
            $formattedWa = '0' . $cleanWa;
        } else {
            $formattedWa = $cleanWa;
        }

        $metode = $cart['hasPhysical'] ? $validated['metode_pengiriman'] : 'digital';
        $ongkir = match ($metode) {
            'kurir_batam' => (int) $storeSetting->local_courier_fee,
            default => 0,
        };
        $ppnRate = $storeSetting->ppn_is_active ? (float) $storeSetting->ppn_rate : 0.0;
        $ppnAmount = $storeSetting->calculatePpn($cart['subtotal']);

        $order = DB::transaction(function () use ($validated, $formattedWa, $metode, $ongkir, $ppnRate, $ppnAmount, $cart, $storeSetting) {
            $orderCode = $this->generateOrderCode();
            $deadlineHours = max(1, (int) ($storeSetting->payment_deadline_hours ?: 24));

            $order = Order::create([
                'order_code' => $orderCode,
                'user_id' => Auth::id(),
                'nama_pembeli' => trim($validated['nama_pembeli']),
                'email_pembeli' => $validated['email_pembeli'] ?? null,
                'no_wa' => $formattedWa,
                'instansi' => $validated['instansi'] ?? null,
                'alamat_pengiriman' => $validated['alamat_pengiriman'] ?? null,
                'kota' => $validated['kota'] ?? ($metode === 'kurir_batam' ? 'Kota Batam' : null),
                'provinsi' => $validated['provinsi'] ?? ($metode === 'kurir_batam' ? 'Kepulauan Riau' : null),
                'kode_pos' => $validated['kode_pos'] ?? null,
                'metode_pengiriman' => $metode,
                'kurir_ekspedisi' => $metode === 'ekspedisi' ? ($validated['kurir_ekspedisi'] ?? 'JNE') : null,
                'ongkir' => $ongkir,
                'subtotal' => $cart['subtotal'],
                'ppn_rate' => $ppnRate,
                'ppn_amount' => $ppnAmount,
                'total' => $cart['subtotal'] + $ppnAmount + $ongkir,
                'catatan' => $validated['catatan'] ?? null,
                'status' => 'menunggu_pembayaran',
                'expired_at' => now()->addHours($deadlineHours),
                'stock_deducted' => $cart['hasPhysical'],
            ]);

            foreach ($cart['items'] as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id' => $item['book']->id,
                    'judul_buku' => $item['book']->judul,
                    'format' => $item['format'],
                    'harga' => $item['harga'],
                    'qty' => $item['qty'],
                    'subtotal' => $item['subtotal'],
                ]);

                // Reservasi stok buku cetak langsung saat pesanan dibuat
                if ($item['format'] === 'cetak') {
                    Book::where('id', $item['book']->id)
                        ->where('stok', '>=', $item['qty'])
                        ->decrement('stok', $item['qty']);
                }
            }

            return $order;
        });

        session()->forget('book_cart');

        // Kirim notifikasi otomatis ke Admin (WA Gateway jika aktif + Email Admin)
        app(OrderNotificationService::class)->notifyNewOrder(
            $order,
            $storeSetting,
            $this->resolveAdminWaNumber()
        );

        return redirect()->route('homepage.pesanan.show', $order->order_code)
            ->with('just_created_order', true)
            ->with('success', 'Pesanan ' . $order->order_code . ' berhasil dibuat! Silakan lakukan transfer sesuai rincian di bawah dan konfirmasi via WhatsApp.');
    }

    public function orderSummary(string $orderCode)
    {
        $order = Order::with('items.book')->where('order_code', $orderCode)->firstOrFail();
        $storeSetting = StoreSetting::current();
        $waNumber = $this->resolveAdminWaNumber();

        $lines = [
            'Halo Admin ' . $storeSetting->store_name . ',',
            'Saya ingin konfirmasi pesanan buku berikut:',
            '',
            '*Kode Pesanan:* ' . $order->order_code,
            '*Nama:* ' . $order->nama_pembeli,
        ];
        if ($order->instansi) {
            $lines[] = '*Instansi / Prodi:* ' . $order->instansi;
        }
        $lines[] = '*Pengiriman:* ' . $order->metode_pengiriman_label;
        if ($order->alamat_pengiriman) {
            $addrParts = array_filter([$order->alamat_pengiriman, $order->kota, $order->provinsi, $order->kode_pos]);
            $lines[] = '*Alamat:* ' . implode(', ', $addrParts);
        }
        $lines[] = '';
        $lines[] = '*Daftar Buku:*';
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
            $lines[] = '*Ongkir:* Mohon diinfokan estimasi ongkir ekspedisi';
        }
        $lines[] = '*Total:* Rp ' . number_format($order->total, 0, ',', '.');
        if ($order->catatan) {
            $lines[] = '*Catatan:* ' . $order->catatan;
        }
        $lines[] = '';
        $lines[] = 'Mohon konfirmasi pesanan ini. Terima kasih.';

        $waCheckoutUrl = 'https://wa.me/' . $waNumber . '?text=' . urlencode(implode("\n", $lines));

        return view('layouts.frontend.pesanan-detail', compact('order', 'waCheckoutUrl', 'waNumber', 'storeSetting'));
    }

    public function publicInvoice(string $orderCode)
    {
        $order = Order::with('items.book')->where('order_code', $orderCode)->firstOrFail();
        $storeSetting = StoreSetting::current();

        return view('pages.orders.invoice', compact('order', 'storeSetting'));
    }

    public function uploadProof(Request $request, string $orderCode)
    {
        $order = Order::where('order_code', $orderCode)->firstOrFail();

        $request->validate([
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if ($order->bukti_transfer) {
            $oldPublic = public_path(ltrim($order->bukti_transfer, '/'));
            if (file_exists($oldPublic)) {
                @unlink($oldPublic);
            } elseif (Storage::disk('public')->exists($order->bukti_transfer)) {
                Storage::disk('public')->delete($order->bukti_transfer);
            }
        }

        $dir = public_path('uploads/orders/proofs');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $file = $request->file('bukti_transfer');
        $filename = 'proof-' . Str::slug($order->order_code) . '-' . time() . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        $order->update([
            'bukti_transfer' => 'uploads/orders/proofs/' . $filename,
            'status' => $order->status === 'menunggu_pembayaran' ? 'menunggu_verifikasi' : $order->status,
        ]);

        // Kirim notifikasi ke Admin bahwa bukti transfer sudah diunggah
        app(OrderNotificationService::class)->notifyProofUploaded(
            $order->fresh(),
            StoreSetting::current(),
            $this->resolveAdminWaNumber()
        );

        return redirect()->route('homepage.pesanan.show', $order->order_code)
            ->with('success', 'Bukti transfer berhasil diunggah. Admin akan segera memverifikasi pembayaran Anda.');
    }

    public function trackOrder(Request $request)
    {
        $order = null;
        $code = trim((string) $request->input('kode', ''));
        if ($code !== '') {
            $order = Order::with('items.book')->where('order_code', $code)->first();
            if ($order) {
                return redirect()->route('homepage.pesanan.show', $order->order_code);
            }

            return back()->with('error', 'Kode pesanan "' . $code . '" tidak ditemukan. Pastikan kode pesanan benar.');
        }

        return view('layouts.frontend.cek-pesanan');
    }

    public function downloadEbook(string $orderCode, OrderItem $item)
    {
        $order = Order::where('order_code', $orderCode)->firstOrFail();
        abort_unless($item->order_id === $order->id && $item->format === 'ebook', 404);
        abort_unless($order->isPaidOrCompleted(), 403, 'Akses E-Book akan aktif setelah pembayaran dikonfirmasi admin.');

        $book = $item->book;
        if (! $book || empty($book->ebook_pdf) || ! Storage::disk('public')->exists($book->ebook_pdf)) {
            return back()->with('error', 'File E-Book belum diunggah oleh admin. Silakan hubungi WhatsApp Admin.');
        }

        return Storage::disk('public')->download($book->ebook_pdf, $book->slug . '-ebook.pdf');
    }

    private function getCartItems(): array
    {
        $raw = session()->get('book_cart', []);
        $items = [];
        $subtotal = 0;
        $hasPhysical = false;
        $totalWeight = 0;

        foreach ($raw as $key => $entry) {
            $book = Book::find($entry['book_id']);
            if (! $book || ! $book->is_active) {
                continue;
            }
            $format = $entry['format'] === 'ebook' ? 'ebook' : 'cetak';
            $qty = $format === 'ebook' ? 1 : max(1, (int) $entry['qty']);
            $harga = $format === 'ebook' ? (int) ($book->harga_ebook ?? 0) : $book->harga_cetak_aktif;
            $lineSub = $harga * $qty;

            if ($format === 'cetak') {
                $hasPhysical = true;
                $totalWeight += ($book->berat_gram ?: 300) * $qty;
            }

            $items[] = [
                'key' => $key,
                'book' => $book,
                'format' => $format,
                'qty' => $qty,
                'harga' => $harga,
                'subtotal' => $lineSub,
            ];
            $subtotal += $lineSub;
        }

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'hasPhysical' => $hasPhysical,
            'totalWeight' => $totalWeight,
        ];
    }

    private function generateOrderCode(): string
    {
        $prefix = 'YP-' . date('Ymd') . '-';
        $count = Order::where('order_code', 'like', $prefix . '%')->count() + 1;
        do {
            $code = $prefix . str_pad((string) $count, 3, '0', STR_PAD_LEFT);
            $count++;
        } while (Order::where('order_code', $code)->exists());

        return $code;
    }

    private function resolveAdminWaNumber(): string
    {
        $storeWa = StoreSetting::current()->wa_admin;
        $waConfig = WaAdminConfig::get();
        $raw = $storeWa ?: ($waConfig->no_wa ?? Contact::first()?->no_wa ?? '6282283958644');
        $clean = preg_replace('/[^0-9]/', '', (string) $raw);
        if (str_starts_with($clean, '0')) {
            $clean = '62' . substr($clean, 1);
        } elseif (str_starts_with($clean, '8')) {
            $clean = '62' . $clean;
        }

        return $clean ?: '6282283958644';
    }
}
