@extends('layouts.frontend.template')

@section('title', 'Pesanan ' . $order->order_code . ' — Penerbit Yapista Ibnu Sina')

@section('content')
@php $st = $order->status_info; @endphp
<section class="py-5" style="background: #f8fafc;">
  <div class="container" style="max-width: 920px;">
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
      <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom pb-4 mb-4">
        <div>
          <span class="badge bg-{{ $st['badge'] }} mb-2 px-3 py-2">{{ $st['label'] }}</span>
          <h1 class="h3 fw-bold mb-1">Kode Pesanan: {{ $order->order_code }}</h1>
          <div class="text-muted small">Dipesan pada {{ $order->created_at->format('d F Y, H:i') }} WIB • Simpan kode pesanan ini untuk cek status kapan saja.</div>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ $waCheckoutUrl }}" target="_blank" rel="noopener" class="btn btn-success fw-bold px-4">
            <i class="bi bi-whatsapp me-1"></i> Konfirmasi &amp; Bayar via WA
          </a>
        </div>
      </div>

      <!-- Rincian Item -->
      <div class="table-responsive mb-4">
        <table class="table align-middle">
          <thead class="table-light">
            <tr>
              <th>Buku</th>
              <th>Format</th>
              <th class="text-center">Qty</th>
              <th class="text-end">Subtotal</th>
              <th class="text-end">Akses</th>
            </tr>
          </thead>
          <tbody>
            @foreach($order->items as $item)
            <tr>
              <td class="fw-semibold">{{ $item->judul_buku }}</td>
              <td>
                @if($item->format === 'ebook')
                  <span class="badge bg-primary-subtle text-primary">E-Book (PDF)</span>
                @else
                  <span class="badge bg-success-subtle text-success">Buku Cetak</span>
                @endif
              </td>
              <td class="text-center">{{ $item->qty }}</td>
              <td class="text-end fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
              <td class="text-end">
                @if($item->format === 'ebook')
                  @if($order->isPaidOrCompleted())
                    <a href="{{ route('homepage.pesanan.ebook', [$order->order_code, $item->id]) }}" class="btn btn-sm btn-primary">
                      <i class="bi bi-download me-1"></i> Unduh E-Book
                    </a>
                  @else
                    <span class="small text-muted">Aktif setelah lunas</span>
                  @endif
                @else
                  <span class="small text-muted">Fisik</span>
                @endif
              </td>
            </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr>
              <td colspan="3" class="text-end text-muted">Subtotal</td>
              <td class="text-end fw-semibold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
              <td></td>
            </tr>
            <tr>
              <td colspan="3" class="text-end text-muted">Ongkos Kirim</td>
              <td class="text-end fw-semibold">Rp {{ number_format($order->ongkir, 0, ',', '.') }}</td>
              <td></td>
            </tr>
            <tr class="table-light">
              <td colspan="3" class="text-end fw-bold fs-6">Total Pembayaran</td>
              <td class="text-end fw-bold fs-5 text-success">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
              <td></td>
            </tr>
          </tfoot>
        </table>
      </div>

      <div class="row g-4">
        <div class="col-md-6">
          <div class="p-3 bg-light rounded-3 h-100 small">
            <h6 class="fw-bold mb-2"><i class="bi bi-truck text-success me-1"></i> Info Pengiriman</h6>
            <div><strong>Nama:</strong> {{ $order->nama_pembeli }}</div>
            <div><strong>WhatsApp:</strong> {{ $order->no_wa }}</div>
            <div><strong>Metode:</strong> {{ $order->metode_pengiriman_label }}</div>
            @if($order->alamat_pengiriman)
              <div class="mt-1"><strong>Alamat:</strong> {{ $order->alamat_pengiriman }} {{ $order->kota ? ', ' . $order->kota : '' }} {{ $order->kode_pos }}</div>
            @endif
            @if($order->nomor_resi)
              <div class="mt-2 p-2 bg-white border rounded"><strong>No. Resi:</strong> <span class="text-success fw-bold">{{ $order->nomor_resi }}</span></div>
            @endif
          </div>
        </div>

        <div class="col-md-6">
          <div class="p-3 border rounded-3 h-100">
            <h6 class="fw-bold mb-2"><i class="bi bi-receipt text-success me-1"></i> Upload Bukti Transfer (Opsional)</h6>
            <p class="small text-muted mb-2">Setelah transfer sesuai info rekening dari Admin WA, Anda dapat mengunggah bukti transfer di sini untuk mempercepat verifikasi.</p>
            @if($order->bukti_transfer)
              <div class="mb-2">
                <a href="{{ route('book.media', ['path' => $order->bukti_transfer]) }}" target="_blank" class="small text-success fw-semibold">
                  <i class="bi bi-check-circle-fill me-1"></i> Bukti transfer sudah diunggah (Lihat)
                </a>
              </div>
            @endif
            @if(!$order->isPaidOrCompleted() && $order->status !== 'dibatalkan')
            <form action="{{ route('homepage.pesanan.proof', $order->order_code) }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="input-group input-group-sm">
                <input type="file" name="bukti_transfer" class="form-control" accept="image/*" required>
                <button type="submit" class="btn btn-success fw-semibold">Upload</button>
              </div>
            </form>
            @endif
          </div>
        </div>
      </div>

      <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between gap-2">
        <a href="{{ route('homepage.katalog') }}" class="btn btn-outline-secondary">
          <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog Buku
        </a>
        <a href="{{ route('homepage.pesanan.track') }}" class="btn btn-outline-success">
          <i class="bi bi-search me-1"></i> Cek Pesanan Lain
        </a>
      </div>
    </div>
  </div>
</section>
@endsection
