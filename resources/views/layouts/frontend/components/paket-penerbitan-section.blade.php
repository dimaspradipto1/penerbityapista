@php
    $waConfig = \App\Support\WaAdminConfig::get();
    $storeWa = \App\Models\StoreSetting::current()->wa_admin ?? null;
    $rawWa = $storeWa ?: ($waConfig->no_wa ?? \App\Models\Contact::first()?->no_wa ?? '6285274398765');
    $cleanWa = preg_replace('/[^0-9]/', '', (string) $rawWa);
    if (str_starts_with($cleanWa, '0')) {
        $cleanWa = '62' . substr($cleanWa, 1);
    } elseif (str_starts_with($cleanWa, '8')) {
        $cleanWa = '62' . $cleanWa;
    }
    $cleanWa = $cleanWa ?: '6285274398765';
@endphp

@if(isset($pakets) && $pakets->count() > 0)
<style>
  .yp-paket-section {
    background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%);
    position: relative;
    overflow: hidden;
  }
  .yp-paket-card {
    background: #ffffff;
    border: 2px solid #d1fae5;
    border-radius: 22px;
    padding: 32px 28px;
    height: 100%;
    display: flex;
    flex-direction: column;
    position: relative;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    box-shadow: 0 10px 28px rgba(2, 56, 20, 0.06);
  }
  .yp-paket-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 42px rgba(2, 56, 20, 0.14);
  }
  .yp-paket-card.is-featured {
    background: linear-gradient(155deg, #023814 0%, #046B26 100%);
    border-color: #FED802;
    color: #ffffff;
    box-shadow: 0 18px 42px rgba(2, 56, 20, 0.26);
  }
  .yp-paket-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 0.76rem;
    font-weight: 800;
    letter-spacing: 0.3px;
    text-transform: uppercase;
  }
  .yp-paket-price {
    font-size: clamp(1.9rem, 3.2vw, 2.45rem);
    font-weight: 900;
    line-height: 1.15;
    letter-spacing: -0.5px;
  }
  .yp-paket-note {
    border-radius: 14px;
    padding: 12px 15px;
    font-size: 0.88rem;
    line-height: 1.5;
  }
  .yp-paket-card:not(.is-featured) .yp-paket-note {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    color: #14532d;
  }
  .yp-paket-card.is-featured .yp-paket-note {
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(254, 216, 2, 0.45);
    color: #f8fafc;
  }
  .yp-paket-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
  .yp-paket-list li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 0.92rem;
    line-height: 1.45;
  }
</style>

<section class="yp-paket-section py-5" id="paket-penerbitan" @if(!empty($orderStyle)) style="{{ $orderStyle }}" @endif>
  <div class="container py-3">
    <div class="text-center mx-auto mb-5" style="max-width: 720px;" data-aos="fade-up">
      <span class="badge rounded-pill mb-2 px-3 py-2" style="background: rgba(4, 107, 38, 0.12); color: #046B26; font-weight: 700; letter-spacing: 0.5px;">
        <i class="bi bi-stars me-1"></i> LAYANAN PAKET PENERBITAN • NASKAH SIAP TERBIT
      </span>
      <h2 class="fw-bold mb-2" style="font-size: clamp(1.65rem, 3vw, 2.3rem); color: #0f172a;">
        Pilihan Paket Penerbitan Buku
      </h2>
      <p class="text-muted mb-0">
        Terbitkan buku ajar, monograf, referensi, dan book chapter ber-ISBN resmi Perpusnas bersama Penerbit Yapista Ibnu Sina dengan fasilitas lengkap dan transparan.
      </p>
    </div>

    @php
      $colClass = match ($pakets->count()) {
          1 => 'col-lg-6 col-md-8',
          2 => 'col-lg-5 col-md-6',
          default => 'col-lg-4 col-md-6',
      };
    @endphp

    <div class="row g-4 justify-content-center align-items-stretch">
      @foreach($pakets as $paket)
        @php
          $waText = "Halo Admin Penerbit Yapista Ibnu Sina,\nSaya berminat mendaftar *{$paket->nama_paket}* (Rp " . number_format($paket->harga, 0, ',', '.') . "). Mohon informasi langkah pengiriman naskah selanjutnya. Terima kasih.";
          $waUrl = 'https://wa.me/' . $cleanWa . '?text=' . urlencode($waText);
        @endphp
        <div class="{{ $colClass }}" data-aos="fade-up" data-aos-delay="{{ $loop->index * 90 }}">
          <div class="yp-paket-card {{ $paket->is_featured ? 'is-featured' : '' }}">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
              <div>
                <h3 class="fw-bold mb-1 {{ $paket->is_featured ? 'text-white' : 'text-dark' }}" style="font-size: 1.4rem;">
                  {{ $paket->nama_paket }}
                </h3>
                @if($paket->subjudul)
                  <div class="small {{ $paket->is_featured ? 'text-white-50' : 'text-muted' }}">{{ $paket->subjudul }}</div>
                @endif
              </div>
              @if($paket->badge)
                <span class="yp-paket-badge" style="{{ $paket->is_featured ? 'background:#FED802;color:#023814;' : 'background:#dcfce7;color:#046B26;' }}">
                  @if($paket->is_featured)<i class="bi bi-award-fill"></i>@endif
                  {{ $paket->badge }}
                </span>
              @endif
            </div>

            <div class="mb-3 pb-3 border-bottom {{ $paket->is_featured ? 'border-white border-opacity-25' : '' }}">
              <div class="yp-paket-price {{ $paket->is_featured ? 'text-warning' : 'text-success' }}">
                Rp {{ number_format($paket->harga, 0, ',', '.') }}
              </div>
              @if($paket->termasuk_hki)
                <span class="badge rounded-pill mt-2 px-3 py-1" style="background: #ef4444; color: #ffffff; font-weight: 700;">
                  <i class="bi bi-patch-check-fill me-1"></i> Sudah Termasuk Pengurusan HKI
                </span>
              @endif
            </div>

            @if($paket->keterangan_cetak)
              <div class="yp-paket-note mb-4">
                <i class="bi bi-book-half me-1"></i> {{ $paket->keterangan_cetak }}
              </div>
            @endif

            <div class="fw-bold small text-uppercase mb-3 {{ $paket->is_featured ? 'text-warning' : 'text-success' }}" style="letter-spacing: 0.6px;">
              Fasilitas yang Didapatkan:
            </div>
            <ul class="yp-paket-list mb-4 flex-grow-1">
              @foreach($paket->fasilitas_list as $fas)
                <li>
                  <i class="bi bi-check-circle-fill flex-shrink-0 mt-1 {{ $paket->is_featured ? 'text-warning' : 'text-success' }}"></i>
                  <span>{{ $fas }}</span>
                </li>
              @endforeach
            </ul>

            <a href="{{ $waUrl }}" target="_blank" rel="noopener"
               class="btn w-100 py-3 fw-bold rounded-pill shadow-sm {{ $paket->is_featured ? '' : 'btn-success' }}"
               @if($paket->is_featured) style="background: #FED802; color: #023814; border: none;" @endif>
              <i class="bi bi-whatsapp me-1"></i> Pilih {{ $paket->nama_paket }} via WA
            </a>
          </div>
        </div>
      @endforeach
    </div>

    @if(empty($hideMoreLink))
      <div class="text-center mt-4 pt-2" data-aos="fade-up">
        <a href="{{ route('homepage.paket-penerbitan') }}" class="btn btn-outline-success rounded-pill px-4 fw-semibold">
          Lihat Detail &amp; Ketentuan Penerbitan <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>
    @endif
  </div>
</section>
@endif
