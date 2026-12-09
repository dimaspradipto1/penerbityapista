<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->order_code }} — {{ $storeSetting->store_name ?? 'Penerbit Yapista Ibnu Sina' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; color: #1e293b; font-family: 'Segoe UI', Arial, sans-serif; }
        .invoice-box {
            position: relative;
            max-width: 840px;
            margin: 28px auto;
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 6px 24px rgba(0,0,0,.07);
            overflow: hidden;
        }
        .paid-stamp {
            position: absolute;
            top: 140px;
            right: 48px;
            border: 4px solid rgba(22, 163, 74, 0.45);
            color: rgba(22, 163, 74, 0.55);
            font-weight: 900;
            font-size: 2rem;
            letter-spacing: 4px;
            padding: 4px 18px;
            border-radius: 8px;
            transform: rotate(-12deg);
            pointer-events: none;
        }
        @media print {
            body { background: #fff; }
            .invoice-box { box-shadow: none; margin: 0; padding: 0; max-width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
@php $store = $storeSetting ?? \App\Models\StoreSetting::current(); @endphp
<div class="invoice-box">
    @if($order->isPaidOrCompleted())
        <div class="paid-stamp">LUNAS</div>
    @endif

    <div class="d-flex justify-content-between align-items-start border-bottom border-2 border-success pb-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('assets/img/logoyapista.png') }}" alt="Logo" style="height: 62px;">
            <div>
                <h4 class="fw-bold mb-0" style="color: #046B26;">{{ strtoupper($store->store_name) }}</h4>
                <div class="small text-muted">Anggota IKAPI Kepulauan Riau No. 014/KEPRI/2024</div>
                <div class="small text-muted">{{ $store->pickup_address }}</div>
            </div>
        </div>
        <div class="text-end">
            <h5 class="fw-bold mb-1">INVOICE / KWITANSI</h5>
            <div class="fw-bold text-success font-monospace">{{ $order->order_code }}</div>
            <div class="small text-muted">Tanggal: {{ $order->created_at->format('d F Y') }}</div>
            <span class="badge bg-{{ $order->status_info['badge'] }} mt-1">{{ $order->status_info['label'] }}</span>
        </div>
    </div>

    <div class="row mb-4 small">
        <div class="col-6">
            <div class="text-muted text-uppercase fw-bold mb-1">Ditagihkan Kepada:</div>
            <div class="fw-bold fs-6">{{ $order->nama_pembeli }}</div>
            @if($order->instansi)
                <div class="fw-semibold text-success">{{ $order->instansi }}</div>
            @endif
            <div>WA: {{ $order->no_wa }}</div>
            @if($order->email_pembeli)<div>Email: {{ $order->email_pembeli }}</div>@endif
            @if($order->alamat_pengiriman)
                <div class="mt-1">{{ implode(', ', array_filter([$order->alamat_pengiriman, $order->kota, $order->provinsi, $order->kode_pos])) }}</div>
            @endif
        </div>
        <div class="col-6 text-end">
            <div class="text-muted text-uppercase fw-bold mb-1">Informasi Pengiriman &amp; Pembayaran:</div>
            <div class="fw-semibold">{{ $order->metode_pengiriman_label }}</div>
            @if($order->nomor_resi)<div>No. Resi: <strong>{{ $order->nomor_resi }}</strong></div>@endif
            @if($order->paid_at)
                <div class="text-success fw-semibold mt-1">Diverifikasi Lunas: {{ $order->paid_at->format('d M Y, H:i') }} WIB</div>
            @elseif($order->expired_at)
                <div class="text-muted mt-1">Batas Bayar: {{ $order->expired_at->format('d M Y, H:i') }} WIB</div>
            @endif
        </div>
    </div>

    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th width="42" class="text-center">No</th>
                <th>Judul Buku</th>
                <th width="115">Format</th>
                <th width="130" class="text-end">Harga</th>
                <th width="65" class="text-center">Qty</th>
                <th width="145" class="text-end">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $idx => $item)
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td class="fw-semibold">{{ $item->judul_buku }}</td>
                <td>{{ $item->format === 'ebook' ? 'E-Book (PDF)' : 'Buku Cetak' }}</td>
                <td class="text-end">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                <td class="text-center">{{ $item->qty }}</td>
                <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="text-end fw-semibold">Subtotal</td>
                <td class="text-end">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
            </tr>
            @if($order->ppn_amount > 0)
            <tr>
                <td colspan="5" class="text-end fw-semibold">PPN ({{ $order->ppn_rate_label }}%)</td>
                <td class="text-end">Rp {{ number_format($order->ppn_amount, 0, ',', '.') }}</td>
            </tr>
            @endif
            <tr>
                <td colspan="5" class="text-end fw-semibold">Ongkos Kirim</td>
                <td class="text-end">Rp {{ number_format($order->ongkir, 0, ',', '.') }}</td>
            </tr>
            <tr class="table-success">
                <td colspan="5" class="text-end fw-bold fs-6">TOTAL PEMBAYARAN</td>
                <td class="text-end fw-bold fs-6">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    @if(!$order->isPaidOrCompleted())
    <div class="p-3 bg-light rounded-3 border small mb-4">
        <div class="fw-bold text-success mb-1">Informasi Transfer Rekening Resmi:</div>
        <div><strong>{{ $store->bank_name }}</strong> — No. Rek: <strong class="font-monospace">{{ $store->bank_account_number }}</strong> a.n. <strong>{{ $store->bank_account_name }}</strong></div>
        @if($store->bank_2_name && $store->bank_2_account_number)
            <div><strong>{{ $store->bank_2_name }}</strong> — No. Rek: <strong class="font-monospace">{{ $store->bank_2_account_number }}</strong> a.n. <strong>{{ $store->bank_2_account_name ?: $store->bank_account_name }}</strong></div>
        @endif
        <div class="text-muted mt-1">Mohon cantumkan kode pesanan <strong>{{ $order->order_code }}</strong> pada berita transfer.</div>
    </div>
    @endif

    <div class="mt-4 d-flex justify-content-between align-items-end small text-muted">
        <div>
            Terima kasih telah berbelanja di <strong>{{ $store->store_name }}</strong>.<br>
            Dokumen ini sah dan diterbitkan secara elektronik oleh sistem (dapat digunakan untuk keperluan SPJ/Administrasi).
        </div>
        <div class="no-print d-flex gap-2">
            <button onclick="window.print()" class="btn btn-success fw-semibold">
                <i class="bi bi-printer me-1"></i> Cetak / Simpan PDF
            </button>
        </div>
    </div>
</div>
</body>
</html>
