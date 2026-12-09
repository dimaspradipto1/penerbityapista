@extends('layouts.frontend.template')

@section('title', 'Keranjang Belanja — Penerbit Yapista Ibnu Sina')

@section('content')
<section class="py-5" style="background: #f8fafc; min-height: 65vh;">
  <div class="container">
    @include('layouts.frontend.components.ecommerce-stepper', ['step' => 1])

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
      <div>
        <h1 class="fw-bold h3 mb-1"><i class="bi bi-cart3 text-success me-2"></i>Keranjang Belanja</h1>
        <p class="text-muted small mb-0">Periksa kembali judul buku, format, dan jumlah pesanan sebelum melanjutkan ke checkout.</p>
      </div>
      <a href="{{ route('homepage.katalog') }}" class="btn btn-outline-success btn-sm rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Lanjut Pilih Buku
      </a>
    </div>

    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    @if(count($cartItems) > 0)
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="bg-white rounded-4 border shadow-sm p-3 p-md-4 mb-3">
          @foreach($cartItems as $item)
          <div class="d-flex flex-wrap flex-sm-nowrap align-items-center gap-3 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
            <img src="{{ $item['book']->cover_url }}" alt="{{ $item['book']->judul }}" class="rounded border shadow-sm" style="width: 66px; height: 90px; object-fit: cover;">
            <div class="flex-grow-1">
              <a href="{{ route('homepage.buku.detail', $item['book']->slug) }}" class="fw-bold text-dark text-decoration-none d-block">{{ $item['book']->judul }}</a>
              <div class="small text-muted">{{ $item['book']->penulis }}</div>
              <div class="mt-1 d-flex flex-wrap align-items-center gap-2">
                @if($item['format'] === 'ebook')
                  <span class="badge bg-primary-subtle text-primary">E-Book (PDF)</span>
                @else
                  <span class="badge bg-success-subtle text-success">Buku Cetak</span>
                  <span class="small text-muted">Stok: {{ (int) $item['book']->stok }} eks</span>
                @endif
                <span class="small fw-semibold text-success">Rp {{ number_format($item['harga'], 0, ',', '.') }}</span>
              </div>
            </div>
            <div class="d-flex align-items-center gap-2">
              @if($item['format'] === 'cetak')
              <form action="{{ route('homepage.cart.update') }}" method="POST" class="d-flex align-items-center">
                @csrf
                <input type="hidden" name="key" value="{{ $item['key'] }}">
                <div class="input-group input-group-sm" style="width: 112px;">
                  <button type="button" class="btn btn-outline-secondary px-2" onclick="let i=this.nextElementSibling; if(Number(i.value)>1){i.value=Number(i.value)-1; this.form.submit();}">−</button>
                  <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" max="{{ max(1, min(50, (int) $item['book']->stok)) }}" class="form-control text-center fw-semibold px-1" onchange="this.form.submit()">
                  <button type="button" class="btn btn-outline-secondary px-2" onclick="let i=this.previousElementSibling; if(Number(i.value)<Number(i.max)){i.value=Number(i.value)+1; this.form.submit();}">+</button>
                </div>
              </form>
              @else
                <span class="badge bg-light text-dark border px-3 py-2">1x</span>
              @endif
              <div class="fw-bold text-end" style="min-width: 108px;">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</div>
              <form action="{{ route('homepage.cart.update') }}" method="POST">
                @csrf
                <input type="hidden" name="key" value="{{ $item['key'] }}">
                <input type="hidden" name="action" value="remove">
                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
              </form>
            </div>
          </div>
          @endforeach
        </div>

        {{-- Banner Pemesanan Kolektif / Grosir Akademik --}}
        @if(!empty($storeSetting?->wholesale_note))
        <div class="bg-white rounded-4 border p-3 d-flex flex-wrap align-items-center justify-content-between gap-2 shadow-sm">
          <div class="small text-muted">
            <i class="bi bi-mortarboard-fill text-success me-1"></i>
            <strong class="text-dark">Pemesanan Kolektif / Kelas:</strong> {{ $storeSetting->wholesale_note }}
          </div>
          <a href="{{ $wholesaleWaUrl }}" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm rounded-pill fw-semibold text-nowrap">
            <i class="bi bi-whatsapp me-1"></i> Tanya Harga Grosir
          </a>
        </div>
        @endif
      </div>

      <div class="col-lg-4">
        <div class="bg-white rounded-4 border shadow-sm p-4 sticky-top" style="top: 90px;">
          <h5 class="fw-bold mb-3">Ringkasan Belanja</h5>
          <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Total Item</span>
            <span class="fw-semibold">{{ collect($cartItems)->sum('qty') }} item</span>
          </div>
          <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
            <span class="text-muted">Subtotal</span>
            <span class="fw-bold fs-5 text-success">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
          </div>
          <p class="small text-muted mb-3">
            <i class="bi bi-shield-check text-success me-1"></i>
            {{ $hasPhysical ? 'Metode pengiriman, rekening transfer resmi, dan invoice tersedia di tahap berikutnya.' : 'Pesanan E-Book bebas ongkos kirim & langsung dapat diunduh setelah verifikasi.' }}
          </p>
          <a href="{{ route('homepage.checkout') }}" class="btn btn-success w-100 py-2 fw-bold rounded-pill">
            Lanjut ke Checkout <i class="bi bi-arrow-right ms-1"></i>
          </a>
        </div>
      </div>
    </div>
    @else
    <div class="bg-white rounded-4 border p-5 text-center">
      <i class="bi bi-cart-x display-4 text-muted"></i>
      <h5 class="fw-bold mt-3">Keranjang Anda masih kosong</h5>
      <p class="text-muted mb-4">Jelajahi koleksi buku ajar, buku referensi, monograf, dan e-book terbitan kami.</p>
      <a href="{{ route('homepage.katalog') }}" class="btn btn-success rounded-pill px-4 py-2 fw-semibold">Mulai Belanja Buku</a>
    </div>
    @endif
  </div>
</section>
@endsection
