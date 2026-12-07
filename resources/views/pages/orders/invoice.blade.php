<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->order_code }} — Penerbit Yapista Ibnu Sina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; color: #1e293b; font-family: 'Segoe UI', Arial, sans-serif; }
        .invoice-box { max-width: 820px; margin: 28px auto; background: #fff; padding: 36px; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,.06); }
        @media print {
            body { background: #fff; }
            .invoice-box { box-shadow: none; margin: 0; padding: 0; max-width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
<div class="invoice-box">
    <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('assets/img/logoyapista.png') }}" alt="Logo" style="height: 58px;">
            <div>
                <h4 class="fw-bold mb-0" style="color: #046B26;">PENERBIT YAPISTA IBNU SINA</h4>
                <div class="small text-muted">Anggota IKAPI Kepulauan Riau No. 014/KEPRI/2024</div>
                <div class="small text-muted">Jl. Teuku Umar, Lubuk Baja, Kota Batam, Kepulauan Riau 29432</div>
            </div>
        </div>
        <div class="text-end">
            <h5 class="fw-bold mb-1">INVOICE RESMI</h5>
            <div class="fw-semibold">{{ $order->order_code }}</div>
            <div class="small text-muted">{{ $order->created_at->format('d F Y') }}</div>
            <span class="badge bg-{{ $order->status_info['badge'] }} mt-1">{{ $order->status_info['label'] }}</span>
        </div>
    </div>

    <div class="row mb-4 small">
        <div class="col-6">
            <div class="text-muted text-uppercase fw-bold mb-1">Ditagihkan Kepada:</div>
            <div class="fw-bold fs-6">{{ $order->nama_pembeli }}</div>
            <div>WA: {{ $order->no_wa }}</div>
            @if($order->email_pembeli)<div>Email: {{ $order->email_pembeli }}</div>@endif
            @if($order->alamat_pengiriman)
                <div class="mt-1">{{ $order->alamat_pengiriman }} {{ $order->kota ? ', ' . $order->kota : '' }} {{ $order->kode_pos }}</div>
            @endif
        </div>
        <div class="col-6 text-end">
            <div class="text-muted text-uppercase fw-bold mb-1">Informasi Pengiriman:</div>
            <div class="fw-semibold">{{ $order->metode_pengiriman_label }}</div>
            @if($order->nomor_resi)<div>No. Resi: <strong>{{ $order->nomor_resi }}</strong></div>@endif
            @if($order->paid_at)<div class="text-success mt-1">Lunas pada: {{ $order->paid_at->format('d M Y H:i') }}</div>@endif
        </div>
    </div>

    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th width="40">No</th>
                <th>Judul Buku</th>
                <th width="110">Format</th>
                <th width="130" class="text-end">Harga</th>
                <th width="65" class="text-center">Qty</th>
                <th width="140" class="text-end">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $idx => $item)
            <tr>
                <td>{{ $idx + 1 }}</td>
                <td>{{ $item->judul_buku }}</td>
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

    <div class="mt-4 d-flex justify-content-between align-items-end small text-muted">
        <div>
            Terima kasih telah berbelanja di <strong>Penerbit Yapista Ibnu Sina</strong>.<br>
            Invoice ini sah dan diterbitkan secara elektronik oleh sistem.
        </div>
        <div class="no-print">
            <button onclick="window.print()" class="btn btn-success"><i class="bi bi-printer"></i> Cetak / Simpan PDF</button>
        </div>
    </div>
</div>
</body>
</html>
