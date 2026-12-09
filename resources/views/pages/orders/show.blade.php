@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <h1>Detail Pesanan {{ $order->order_code }}</h1>
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">Pesanan Buku</a></li>
                <li class="breadcrumb-item active">{{ $order->order_code }}</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('orders.invoice', $order) }}" target="_blank" class="btn btn-outline-dark">
            <i class="bi bi-printer me-1"></i> Cetak Invoice
        </a>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3">
        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@php
    $st = $order->status_info;
    $waClean = preg_replace('/[^0-9]/', '', $order->no_wa);
    if (str_starts_with($waClean, '0')) $waClean = '62' . substr($waClean, 1);
    $waMsg = urlencode("Halo {$order->nama_pembeli}, kami dari Penerbit Yapista Ibnu Sina menginformasikan status pesanan Anda ({$order->order_code}) saat ini: {$st['label']}." . ($order->nomor_resi ? " Nomor Resi: {$order->nomor_resi}." : ''));
@endphp

<div class="row g-4 mt-1">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body pt-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title pt-0 mb-0">Item Pesanan</h5>
                    <span class="badge bg-{{ $st['badge'] }} fs-6">{{ $st['label'] }}</span>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Judul Buku</th>
                                <th>Format</th>
                                <th class="text-end">Harga</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item->judul_buku }}</td>
                                <td>
                                    @if($item->format === 'ebook')
                                        <span class="badge" style="background:#dbeafe;color:#1e40af;font-weight:600;">E-Book (PDF)</span>
                                    @else
                                        <span class="badge" style="background:#dcfce7;color:#166534;font-weight:600;">Buku Cetak</span>
                                    @endif
                                </td>
                                <td class="text-end">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $item->qty }}</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-end text-muted">Subtotal</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @if($order->ppn_amount > 0)
                            <tr>
                                <td colspan="4" class="text-end text-muted">PPN ({{ $order->ppn_rate_label }}%)</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($order->ppn_amount, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                            <tr>
                                <td colspan="4" class="text-end text-muted">Ongkos Kirim</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($order->ongkir, 0, ',', '.') }}</td>
                            </tr>
                            <tr class="table-light">
                                <td colspan="4" class="text-end fw-bold fs-6">Total Bayar</td>
                                <td class="text-end fw-bold fs-5 text-success">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body pt-4">
                <h5 class="card-title pt-0 mb-3">Data Pembeli & Pengiriman</h5>
                <div class="row g-3 small">
                    <div class="col-md-6">
                        <div class="text-muted">Nama Pembeli</div>
                        <div class="fw-semibold fs-6">{{ $order->nama_pembeli }}</div>
                        @if($order->instansi)
                            <div class="text-success fw-semibold">{{ $order->instansi }}</div>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted">WhatsApp / Email</div>
                        <div class="fw-semibold">
                            {{ $order->no_wa }}
                            <a href="https://wa.me/{{ $waClean }}?text={{ $waMsg }}" target="_blank" class="btn btn-sm btn-success ms-2 py-0 px-2">
                                <i class="bi bi-whatsapp"></i> Chat Pembeli
                            </a>
                        </div>
                        @if($order->email_pembeli)<div class="text-muted">{{ $order->email_pembeli }}</div>@endif
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted">Metode Pengiriman</div>
                        <div class="fw-semibold">{{ $order->metode_pengiriman_label }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted">Tanggal Pesan</div>
                        <div class="fw-semibold">{{ $order->created_at->format('d M Y, H:i') }} WIB</div>
                        @if($order->expired_at && $order->status === 'menunggu_pembayaran')
                            <div class="small {{ $order->is_expired ? 'text-danger fw-semibold' : 'text-muted' }}">
                                Batas Bayar: {{ $order->expired_at->format('d M Y, H:i') }} WIB
                            </div>
                        @endif
                    </div>
                    @if($order->alamat_pengiriman)
                    <div class="col-12">
                        <div class="text-muted">Alamat Pengiriman</div>
                        <div class="fw-semibold">{{ implode(', ', array_filter([$order->alamat_pengiriman, $order->kota, $order->provinsi, $order->kode_pos])) }}</div>
                    </div>
                    @endif
                    @if($order->catatan)
                    <div class="col-12">
                        <div class="text-muted">Catatan Pembeli</div>
                        <div class="p-2 bg-light rounded">{{ $order->catatan }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body pt-4">
                <h5 class="card-title pt-0 mb-3">Update Status & Pengiriman</h5>
                <form action="{{ route('orders.update', $order) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Pesanan</label>
                        <select name="status" class="form-select">
                            @foreach($statusLabels as $key => $info)
                                <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>{{ $info['label'] }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Mengubah ke <em>Diproses/Dikirim/Selesai</em> mengaktifkan akses E-Book. Mengubah ke <em>Dibatalkan</em> otomatis mengembalikan stok buku cetak.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ongkos Kirim (Rp)</label>
                        <input type="number" name="ongkir" class="form-control" value="{{ $order->ongkir }}" min="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kurir / Ekspedisi</label>
                        <input type="text" name="kurir_ekspedisi" class="form-control" value="{{ $order->kurir_ekspedisi }}" placeholder="JNE / J&T / Pos / Kurir Batam">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor Resi</label>
                        <input type="text" name="nomor_resi" class="form-control" value="{{ $order->nomor_resi }}" placeholder="Masukkan nomor resi pengiriman">
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-semibold"><i class="bi bi-check2-circle me-1"></i> Simpan Update</button>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body pt-4">
                <h5 class="card-title pt-0 mb-3">Bukti Transfer</h5>
                @if($order->bukti_transfer_url)
                    <a href="{{ $order->bukti_transfer_url }}" target="_blank">
                        <img src="{{ $order->bukti_transfer_url }}" alt="Bukti Transfer" class="img-fluid rounded border shadow-sm">
                    </a>
                    <div class="small text-muted mt-2">Klik gambar untuk memperbesar.</div>
                @else
                    <div class="text-muted small py-3 text-center bg-light rounded">
                        Belum ada bukti transfer yang diunggah. Konfirmasi dapat dilakukan via WhatsApp.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
