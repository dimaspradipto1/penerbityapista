@extends('layouts.frontend.template')

@section('title', $book->judul . ' — Penerbit Yapista Ibnu Sina')
@section('meta_description', Str::limit(strip_tags($book->sinopsis ?: ($book->judul . ' oleh ' . $book->penulis . ' — Terbitan Penerbit Yapista Ibnu Sina.')), 160))
@section('meta_keywords', strtolower($book->judul) . ', ' . strtolower($book->penulis) . ', ' . ($book->isbn ? 'isbn ' . $book->isbn . ', ' : '') . 'penerbit yapista ibnu sina')
@section('og_type', 'book')
@section('og_image', $book->cover_url)

@section('content')
@php
    $waDirectMsg = urlencode("Halo Admin Penerbit Yapista Ibnu Sina, saya tertarik memesan buku:\n*{$book->judul}*\nPenulis: {$book->penulis}\nISBN: " . ($book->isbn ?: '-') . "\nMohon informasi ketersediaan dan cara pemesanannya.");
    $schemaBook = [
        '@context' => 'https://schema.org',
        '@type' => 'Book',
        'name' => $book->judul,
        'author' => ['@type' => 'Person', 'name' => $book->penulis],
        'publisher' => ['@type' => 'Organization', 'name' => 'Penerbit Yapista Ibnu Sina'],
        'isbn' => $book->isbn ?: $book->e_isbn,
        'datePublished' => (string) ($book->tahun_terbit ?: date('Y')),
        'inLanguage' => $book->bahasa ?: 'id',
        'image' => $book->cover_url,
        'description' => Str::limit(strip_tags($book->sinopsis ?? ''), 250),
        'offers' => [
            '@type' => 'Offer',
            'priceCurrency' => 'IDR',
            'price' => $book->tersedia_cetak ? $book->harga_cetak_aktif : ($book->harga_ebook ?? 0),
            'availability' => $book->status_stok === 'habis' ? 'https://schema.org/OutOfStock' : 'https://schema.org/InStock',
            'url' => url()->current(),
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($schemaBook, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

<section class="py-4" style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ route('homepage') }}" class="text-decoration-none text-success">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('homepage.katalog') }}" class="text-decoration-none text-success">Katalog Buku</a></li>
        @if($book->category)
          <li class="breadcrumb-item"><a href="{{ route('homepage.katalog', ['kategori' => $book->category->slug]) }}" class="text-decoration-none text-success">{{ $book->category->name }}</a></li>
        @endif
        <li class="breadcrumb-item active text-truncate" style="max-width: 280px;">{{ $book->judul }}</li>
      </ol>
    </nav>
  </div>
</section>

<section class="py-5 bg-white">
  <div class="container">
    @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="row g-5">
      <!-- Cover & Preview -->
      <div class="col-lg-4">
        <div class="bg-light rounded-4 p-4 text-center border position-relative">
          @if($book->persen_diskon > 0)
            <span class="badge bg-danger position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill">Hemat {{ $book->persen_diskon }}%</span>
          @endif
          <img src="{{ $book->cover_url }}" alt="{{ $book->judul }}" class="img-fluid rounded shadow" style="max-height: 430px; object-fit: contain;">
        </div>

        <div class="d-grid gap-2 mt-3">
          @if($book->preview_pdf)
            <a href="{{ route('book.media', ['path' => $book->preview_pdf]) }}" target="_blank" class="btn btn-outline-dark fw-semibold">
              <i class="bi bi-file-earmark-pdf text-danger me-1"></i> Baca Preview / Daftar Isi (PDF)
            </a>
          @endif
          @if($book->link_ypread)
            <a href="{{ $book->link_ypread }}" target="_blank" rel="noopener" class="btn btn-outline-primary fw-semibold">
              <i class="bi bi-tablet me-1"></i> Baca di YP Read
            </a>
          @endif
        </div>
      </div>

      <!-- Info & Order Box -->
      <div class="col-lg-8">
        <div class="d-flex flex-wrap gap-2 mb-2">
          <span class="badge bg-success-subtle text-success px-3 py-2">{{ $book->jenis_buku }}</span>
          @if($book->bidang_ilmu)
            <span class="badge bg-light text-dark border px-3 py-2">{{ $book->bidang_ilmu }}</span>
          @endif
          @if($book->is_bestseller)
            <span class="badge text-dark px-3 py-2" style="background:#FED802;"><i class="bi bi-star-fill me-1"></i> Bestseller</span>
          @endif
          @if($book->status_stok === 'ready')
            <span class="badge bg-success px-3 py-2">Ready Stock ({{ $book->stok }} eks)</span>
          @elseif($book->status_stok === 'preorder')
            <span class="badge bg-warning text-dark px-3 py-2">Pre-Order</span>
          @else
            <span class="badge bg-danger px-3 py-2">Stok Habis</span>
          @endif
        </div>

        <h1 class="fw-bold text-dark mb-1" style="font-size: clamp(1.5rem, 2.6vw, 2.1rem); line-height: 1.28;">{{ $book->judul }}</h1>
        @if($book->subjudul)
          <p class="text-muted fs-6 mb-2">{{ $book->subjudul }}</p>
        @endif

        <div class="mb-4 text-secondary">
          <i class="bi bi-person-fill text-success me-1"></i> <strong>{{ $book->penulis }}</strong>
          @if($book->afiliasi_penulis)
            <span class="text-muted"> — {{ $book->afiliasi_penulis }}</span>
          @endif
        </div>

        <!-- Form Pilih Format & Beli -->
        <div class="p-4 rounded-4 border mb-4" style="background: #f8fafc;">
          <form action="{{ route('homepage.cart.add') }}" method="POST" id="addToCartForm">
            @csrf
            <input type="hidden" name="book_id" value="{{ $book->id }}">
            <input type="hidden" name="buy_now" id="buyNowInput" value="0">

            <label class="form-label fw-bold small text-uppercase text-muted mb-2">Pilih Format Buku</label>
            <div class="row g-2 mb-3">
              @if($book->tersedia_cetak)
              <div class="col-sm-6">
                <label class="d-block border rounded-3 p-3 bg-white cursor-pointer format-option">
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="format" value="cetak" id="fmtCetak" checked onchange="toggleQtyBox()">
                    <span class="fw-bold text-dark">Buku Cetak (Fisik)</span>
                  </div>
                  <div class="mt-1 ps-4">
                    <span class="fs-5 fw-bold text-success">Rp {{ number_format($book->harga_cetak_aktif, 0, ',', '.') }}</span>
                    @if($book->persen_diskon > 0)
                      <small class="text-decoration-line-through text-muted ms-1">Rp {{ number_format($book->harga_cetak, 0, ',', '.') }}</small>
                    @endif
                  </div>
                </label>
              </div>
              @endif

              @if($book->tersedia_ebook)
              <div class="col-sm-6">
                <label class="d-block border rounded-3 p-3 bg-white cursor-pointer format-option">
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="format" value="ebook" id="fmtEbook" {{ !$book->tersedia_cetak ? 'checked' : '' }} onchange="toggleQtyBox()">
                    <span class="fw-bold text-dark">E-Book (PDF Digital)</span>
                  </div>
                  <div class="mt-1 ps-4">
                    <span class="fs-5 fw-bold text-primary">Rp {{ number_format($book->harga_ebook ?? 0, 0, ',', '.') }}</span>
                    <small class="text-muted d-block">Tanpa ongkir • Akses setelah lunas</small>
                  </div>
                </label>
              </div>
              @endif
            </div>

            <div class="row g-2 align-items-center">
              <div class="col-auto" id="qtyWrapper">
                <label class="small fw-semibold text-muted d-block mb-1">Jumlah</label>
                <input type="number" name="qty" value="1" min="1" max="{{ max(1, $book->stok) }}" class="form-control text-center fw-bold" style="width: 86px;">
              </div>
              <div class="col d-flex flex-wrap gap-2 pt-3">
                @if($book->status_stok !== 'habis')
                  <button type="submit" onclick="document.getElementById('buyNowInput').value='0'" class="btn btn-outline-success fw-semibold px-4 py-2">
                    <i class="bi bi-cart-plus me-1"></i> Tambah ke Keranjang
                  </button>
                  <button type="submit" onclick="document.getElementById('buyNowInput').value='1'" class="btn btn-success fw-semibold px-4 py-2">
                    <i class="bi bi-bag-check me-1"></i> Beli Sekarang
                  </button>
                @endif
                <a href="https://wa.me/{{ $waNumber }}?text={{ $waDirectMsg }}" target="_blank" rel="noopener" class="btn btn-outline-dark fw-semibold px-3 py-2">
                  <i class="bi bi-whatsapp text-success me-1"></i> Pesan via WA
                </a>
              </div>
            </div>
          </form>

          @if($book->link_shopee || $book->link_tokopedia)
            <div class="mt-3 pt-3 border-top d-flex flex-wrap align-items-center gap-2 small">
              <span class="text-muted fw-semibold">Atau beli di marketplace resmi:</span>
              @if($book->link_shopee)
                <a href="{{ $book->link_shopee }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-danger rounded-pill px-3">Shopee</a>
              @endif
              @if($book->link_tokopedia)
                <a href="{{ $book->link_tokopedia }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-success rounded-pill px-3">Tokopedia</a>
              @endif
            </div>
          @endif
        </div>

        <!-- Tabs: Sinopsis, Daftar Isi, Spesifikasi Akademik -->
        <ul class="nav nav-tabs mb-3" role="tablist">
          <li class="nav-item"><button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#tabSinopsis" type="button">Sinopsis</button></li>
          @if($book->daftar_isi)
            <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tabDaftarIsi" type="button">Daftar Isi</button></li>
          @endif
          <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tabSpek" type="button">Spesifikasi &amp; Metadata</button></li>
        </ul>

        <div class="tab-content">
          <div class="tab-pane fade show active" id="tabSinopsis">
            <div class="text-secondary" style="line-height: 1.8;">
              @if(str_contains($book->sinopsis ?? '', '<'))
                {!! $book->sinopsis !!}
              @else
                {!! nl2br(e($book->sinopsis ?: 'Sinopsis buku sedang dilengkapi oleh tim redaksi Penerbit Yapista Ibnu Sina.')) !!}
              @endif
            </div>
          </div>

          @if($book->daftar_isi)
          <div class="tab-pane fade" id="tabDaftarIsi">
            @if(str_contains($book->daftar_isi, '<'))
              <div class="text-secondary" style="line-height: 1.8;">{!! $book->daftar_isi !!}</div>
            @else
              <ul class="list-group list-group-flush">
                @foreach(preg_split('/\r\n|\r|\n/', trim($book->daftar_isi)) as $bab)
                  @if(trim($bab) !== '')
                    <li class="list-group-item px-0"><i class="bi bi-check2-circle text-success me-2"></i>{{ trim($bab) }}</li>
                  @endif
                @endforeach
              </ul>
            @endif
          </div>
          @endif

          <div class="tab-pane fade" id="tabSpek">
            <table class="table table-sm table-bordered">
              <tbody>
                <tr><th width="34%" class="bg-light">Penerbit</th><td>Penerbit Yapista Ibnu Sina (Anggota IKAPI Kepri No. 014/KEPRI/2024)</td></tr>
                <tr><th class="bg-light">ISBN (Cetak)</th><td>{{ $book->isbn ?: 'Dalam Proses' }}</td></tr>
                @if($book->e_isbn)<tr><th class="bg-light">e-ISBN (Digital)</th><td>{{ $book->e_isbn }}</td></tr>@endif
                <tr><th class="bg-light">Penulis</th><td>{{ $book->penulis }}</td></tr>
                @if($book->editor)<tr><th class="bg-light">Editor</th><td>{{ $book->editor }}</td></tr>@endif
                <tr><th class="bg-light">Tahun Terbit / Edisi</th><td>{{ $book->tahun_terbit ?: '-' }} ({{ $book->edisi ?: 'Cetakan I' }})</td></tr>
                <tr><th class="bg-light">Jumlah Halaman</th><td>{{ $book->jumlah_halaman ?: '-' }}</td></tr>
                <tr><th class="bg-light">Ukuran &amp; Berat</th><td>{{ $book->ukuran_buku ?: '-' }} • {{ $book->berat_gram }} gram</td></tr>
                <tr><th class="bg-light">Bahasa</th><td>{{ $book->bahasa }}</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Buku Terkait -->
    @if($relatedBooks->count() > 0)
    <div class="mt-5 pt-5 border-top">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Buku Terkait Lainnya</h3>
        <a href="{{ route('homepage.katalog') }}" class="text-success fw-semibold text-decoration-none">Lihat Semua <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="row g-4">
        @foreach($relatedBooks as $rel)
        <div class="col-6 col-md-3">
          <div class="card h-100 border rounded-3 overflow-hidden shadow-sm">
            <a href="{{ route('homepage.buku.detail', $rel->slug) }}" class="bg-light p-3 text-center d-block" style="height: 210px;">
              <img src="{{ $rel->cover_url }}" alt="{{ $rel->judul }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
            </a>
            <div class="card-body d-flex flex-column">
              <a href="{{ route('homepage.buku.detail', $rel->slug) }}" class="fw-bold text-dark text-decoration-none small mb-1">{{ Str::limit($rel->judul, 52) }}</a>
              <small class="text-muted mb-2">{{ Str::limit($rel->penulis, 36) }}</small>
              <div class="mt-auto fw-bold text-success">Rp {{ number_format($rel->tersedia_cetak ? $rel->harga_cetak_aktif : ($rel->harga_ebook ?? 0), 0, ',', '.') }}</div>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
    @endif
  </div>
</section>

<script>
function toggleQtyBox() {
  const ebook = document.getElementById('fmtEbook');
  const qtyWrap = document.getElementById('qtyWrapper');
  if (ebook && ebook.checked && qtyWrap) {
    qtyWrap.style.display = 'none';
  } else if (qtyWrap) {
    qtyWrap.style.display = 'block';
  }
}
document.addEventListener('DOMContentLoaded', toggleQtyBox);
</script>
@endsection
