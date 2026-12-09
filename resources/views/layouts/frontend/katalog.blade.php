@extends('layouts.frontend.template')

@section('title', 'Katalog Buku & E-Book — Penerbit Yapista Ibnu Sina')
@section('meta_description', 'Jelajahi katalog resmi buku ajar, buku referensi, monograf, book chapter, dan e-book ber-ISBN terbitan Penerbit Yapista Ibnu Sina Batam.')
@section('meta_keywords', 'katalog buku penerbit yapista ibnu sina, toko buku akademik batam, buku ajar isbn, buku referensi, monograf, ebook yapista')

@section('content')
<style>
  .yp-catalog-hero {
    background: linear-gradient(135deg, var(--uis-green-dark, #023814) 0%, var(--uis-green, #046B26) 100%);
    color: #fff;
    padding: 48px 0 40px;
  }
  .yp-catalog-hero h1 {
    color: #ffffff !important;
  }
  .yp-book-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    overflow: hidden;
    transition: transform .22s ease, box-shadow .22s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
  }
  .yp-book-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 14px 32px rgba(4, 107, 38, 0.12);
    border-color: rgba(4, 107, 38, 0.35);
  }
  .yp-book-cover-wrap {
    position: relative;
    background: #f8fafc;
    aspect-ratio: 3 / 4;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
  }
  .yp-book-cover-wrap img {
    max-height: 100%;
    max-width: 100%;
    object-fit: contain;
    border-radius: 6px;
    box-shadow: 0 8px 18px rgba(15, 23, 42, 0.14);
    transition: transform .3s ease;
  }
  .yp-book-card:hover .yp-book-cover-wrap img {
    transform: scale(1.03);
  }
  .yp-badge-stack {
    position: absolute;
    top: 10px;
    left: 10px;
    display: flex;
    flex-direction: column;
    gap: 5px;
    z-index: 2;
  }
  .yp-book-body {
    padding: 16px;
    display: flex;
    flex-direction: column;
    flex: 1;
  }
  .yp-book-title {
    font-weight: 700;
    font-size: 0.96rem;
    line-height: 1.38;
    color: #0f172a;
    text-decoration: none;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  .yp-book-title:hover { color: var(--uis-green, #046B26); }
  .yp-pill-cat {
    border: 1px solid #cbd5e1;
    border-radius: 999px;
    padding: 6px 14px;
    font-size: 0.85rem;
    font-weight: 600;
    color: #334155;
    background: #fff;
    text-decoration: none;
    transition: all .2s;
  }
  .yp-pill-cat:hover, .yp-pill-cat.active {
    background: var(--uis-green, #046B26);
    border-color: var(--uis-green, #046B26);
    color: #fff;
  }
</style>

<!-- Header Katalog + Search Bar -->
<section class="yp-catalog-hero">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <span class="badge rounded-pill mb-2 px-3 py-2" style="background: rgba(254, 216, 2, 0.2); color: #FED802; font-weight: 700;">
          <i class="bi bi-patch-check-fill me-1"></i> Anggota IKAPI Kepri No. 014/KEPRI/2024
        </span>
        <h1 class="fw-bold mb-2 text-white" style="font-size: clamp(1.65rem, 3vw, 2.35rem); color: #ffffff !important;">Katalog Buku &amp; E-Book</h1>
        <p class="mb-0 opacity-90">Temukan buku ajar, buku referensi, monograf, dan book chapter ber-ISBN resmi terbitan Penerbit Yapista Ibnu Sina.</p>
      </div>
      <div class="col-lg-5">
        <form action="{{ route('homepage.katalog') }}" method="GET" class="bg-white p-2 rounded-pill shadow-sm d-flex align-items-center">
          @if(request('kategori'))<input type="hidden" name="kategori" value="{{ request('kategori') }}">@endif
          <input type="text" name="q" value="{{ request('q') }}" class="form-control border-0 bg-transparent ps-3" placeholder="Cari judul buku, penulis, atau ISBN...">
          <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold">
            <i class="bi bi-search me-1"></i> Cari
          </button>
        </form>
      </div>
    </div>
  </div>
</section>

<section class="py-5" style="background: #f8fafc;">
  <div class="container">
    @if(session('error'))
      <div class="alert alert-warning alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <!-- Category Pills -->
    <div class="d-flex flex-wrap gap-2 mb-4">
      <a href="{{ route('homepage.katalog', request()->except(['kategori', 'page'])) }}" class="yp-pill-cat {{ !request('kategori') ? 'active' : '' }}">
        Semua Buku
      </a>
      @foreach($categories as $cat)
        <a href="{{ route('homepage.katalog', array_merge(request()->except('page'), ['kategori' => $cat->slug])) }}" class="yp-pill-cat {{ request('kategori') === $cat->slug ? 'active' : '' }}">
          <i class="bi {{ $cat->icon ?: 'bi-book' }} me-1"></i> {{ $cat->name }}
          <span class="ms-1 opacity-75">({{ $cat->books_count }})</span>
        </a>
      @endforeach
    </div>

    <!-- Filter Bar -->
    <form method="GET" action="{{ route('homepage.katalog') }}" class="bg-white p-3 rounded-3 border shadow-sm mb-4">
      @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
      @if(request('kategori'))<input type="hidden" name="kategori" value="{{ request('kategori') }}">@endif
      <div class="row g-2 align-items-center">
        <div class="col-md-4">
          <select name="bidang" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Semua Bidang Ilmu</option>
            @foreach($bidangList as $bidang)
              <option value="{{ $bidang }}" {{ request('bidang') === $bidang ? 'selected' : '' }}>{{ $bidang }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <select name="format" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Semua Format (Cetak &amp; E-Book)</option>
            <option value="cetak" {{ request('format') === 'cetak' ? 'selected' : '' }}>Buku Cetak</option>
            <option value="ebook" {{ request('format') === 'ebook' ? 'selected' : '' }}>Tersedia E-Book</option>
          </select>
        </div>
        <div class="col-md-3">
          <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="terbaru" {{ request('sort', 'terbaru') === 'terbaru' ? 'selected' : '' }}>Urutkan: Terbaru</option>
            <option value="terlaris" {{ request('sort') === 'terlaris' ? 'selected' : '' }}>Urutkan: Terlaris</option>
            <option value="termurah" {{ request('sort') === 'termurah' ? 'selected' : '' }}>Harga: Termurah</option>
            <option value="termahal" {{ request('sort') === 'termahal' ? 'selected' : '' }}>Harga: Termahal</option>
          </select>
        </div>
        <div class="col-md-2 text-md-end">
          <span class="small text-muted fw-semibold">{{ $books->total() }} buku ditemukan</span>
          @if(request()->hasAny(['q', 'kategori', 'bidang', 'format', 'sort']))
            <a href="{{ route('homepage.katalog') }}" class="small text-danger ms-2 text-decoration-none">Reset</a>
          @endif
        </div>
      </div>
    </form>

    <!-- Grid Buku -->
    @if($books->count() > 0)
      <div class="row g-4">
        @foreach($books as $book)
        <div class="col-6 col-md-4 col-lg-3">
          <div class="yp-book-card">
            <a href="{{ route('homepage.buku.detail', $book->slug) }}" class="yp-book-cover-wrap text-decoration-none">
              <div class="yp-badge-stack">
                @if($book->persen_diskon > 0)
                  <span class="badge bg-danger rounded-pill">-{{ $book->persen_diskon }}%</span>
                @endif
                @if($book->is_bestseller)
                  <span class="badge text-dark rounded-pill" style="background:#FED802;"><i class="bi bi-star-fill me-1"></i>Bestseller</span>
                @endif
                @if($book->status_stok === 'preorder')
                  <span class="badge bg-info text-dark rounded-pill">Pre-Order</span>
                @endif
              </div>
              <img src="{{ $book->cover_url }}" alt="{{ $book->judul }}" loading="lazy">
            </a>

            <div class="yp-book-body">
              <div class="d-flex flex-wrap gap-1 mb-2">
                <span class="badge bg-success-subtle text-success" style="font-size: 0.7rem;">{{ $book->jenis_buku }}</span>
                @if($book->tersedia_ebook)
                  <span class="badge bg-primary-subtle text-primary" style="font-size: 0.7rem;">E-Book</span>
                @endif
              </div>

              <a href="{{ route('homepage.buku.detail', $book->slug) }}" class="yp-book-title mb-1">{{ $book->judul }}</a>
              <div class="small text-muted mb-2 text-truncate">{{ $book->penulis }}</div>

              @if($book->isbn)
                <div class="text-muted mb-2" style="font-size: 0.74rem;"><i class="bi bi-upc-scan me-1"></i>ISBN: {{ $book->isbn }}</div>
              @endif

              <div class="mt-auto pt-2 border-top">
                <div class="d-flex align-items-baseline gap-2 mb-2">
                  @if($book->tersedia_cetak)
                    <span class="fw-bold text-success fs-6">Rp {{ number_format($book->harga_cetak_aktif, 0, ',', '.') }}</span>
                    @if($book->persen_diskon > 0)
                      <small class="text-decoration-line-through text-muted">Rp {{ number_format($book->harga_cetak, 0, ',', '.') }}</small>
                    @endif
                  @elseif($book->tersedia_ebook)
                    <span class="fw-bold text-primary fs-6">Rp {{ number_format($book->harga_ebook ?? 0, 0, ',', '.') }}</span>
                  @endif
                </div>

                <div class="d-flex gap-1">
                  <a href="{{ route('homepage.buku.detail', $book->slug) }}" class="btn btn-sm btn-outline-success flex-fill fw-semibold">Detail</a>
                  @if($book->status_stok !== 'habis')
                    <form action="{{ route('homepage.cart.add') }}" method="POST" class="d-inline">
                      @csrf
                      <input type="hidden" name="book_id" value="{{ $book->id }}">
                      <input type="hidden" name="format" value="{{ $book->tersedia_cetak ? 'cetak' : 'ebook' }}">
                      <input type="hidden" name="qty" value="1">
                      <button type="submit" class="btn btn-sm btn-success" title="Tambah ke Keranjang">
                        <i class="bi bi-cart-plus"></i>
                      </button>
                    </form>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>
        @endforeach
      </div>

      <div class="mt-5 d-flex justify-content-center">
        {{ $books->links() }}
      </div>
    @else
      <div class="bg-white rounded-4 border p-5 text-center">
        <i class="bi bi-journal-x display-4 text-muted"></i>
        <h5 class="fw-bold mt-3">Buku tidak ditemukan</h5>
        <p class="text-muted mb-3">Coba ubah kata kunci pencarian atau filter kategori Anda.</p>
        <a href="{{ route('homepage.katalog') }}" class="btn btn-success rounded-pill px-4">Lihat Semua Buku</a>
      </div>
    @endif
  </div>
</section>
@endsection
