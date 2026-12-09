@extends('layouts.frontend.template')

@section('title', 'Struktur Penerbit & Dewan Redaksi — Penerbit Yapista Ibnu Sina')
@section('meta_description', 'Struktur organisasi, pimpinan, dewan redaksi, divisi produksi, pemasaran, dan tim manajemen Penerbit Yayasan Pendidikan Ibnu Sina Batam.')
@section('meta_keywords', 'struktur penerbit yapista ibnu sina, dewan redaksi yapista, pimpinan penerbit yapista, yapista batam')

@push('styles')
<style>
  .struktur-interactive-section {
    padding: 48px 0 80px;
    background: #f8fafc;
  }
  .struktur-stage-card {
    background: #ffffff;
    border: 1.5px solid #e2efe6;
    border-radius: 20px;
    padding: 16px;
    box-shadow: 0 12px 32px rgba(2, 56, 20, 0.08);
  }
  .struktur-img-stage {
    position: relative;
    width: 100%;
    border-radius: 14px;
    overflow: hidden;
    background: #edf7f0;
    user-select: none;
  }
  .struktur-img-stage > img {
    width: 100%;
    height: auto;
    display: block;
  }
  /* Hotspot interaktif di atas masing-masing kartu struktur */
  .struktur-hotspot {
    position: absolute;
    border-radius: 12px;
    border: 2px solid transparent;
    background: rgba(254, 216, 2, 0);
    cursor: pointer;
    transition: all 0.22s ease;
    z-index: 3;
    padding: 0;
  }
  .struktur-hotspot:hover,
  .struktur-hotspot.is-active {
    border-color: #FED802;
    background: rgba(254, 216, 2, 0.14);
    box-shadow: 0 0 0 3px rgba(4, 107, 38, 0.45), 0 10px 26px rgba(2, 56, 20, 0.35);
    z-index: 6;
  }
  /* Kartu Zoom Pop-out tepat di atas kartu yang di-hover/klik */
  .struktur-zoom-lens {
    position: absolute;
    display: none;
    pointer-events: none;
    z-index: 20;
    border-radius: 14px;
    border: 3px solid #FED802;
    box-shadow: 0 18px 40px rgba(2, 56, 20, 0.42), 0 0 0 2px #046B26;
    background-repeat: no-repeat;
    background-color: #ffffff;
    transform-origin: center center;
    transition: transform 0.18s ease, opacity 0.18s ease;
  }
  .struktur-zoom-lens.show {
    display: block;
    animation: ypZoomPop 0.18s ease-out both;
  }
  @keyframes ypZoomPop {
    from { opacity: 0; transform: scale(0.92); }
    to { opacity: 1; transform: scale(1); }
  }

  /* Panel Modal Detail di Sisi Kanan */
  .struktur-detail-modal-card {
    background: #ffffff;
    border: 1.5px solid #dbece0;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 16px 38px rgba(2, 56, 20, 0.12);
    position: sticky;
    top: 96px;
    transition: transform 0.22s ease, box-shadow 0.22s ease;
  }
  .struktur-detail-header {
    background: linear-gradient(135deg, #023814 0%, #046B26 100%);
    color: #ffffff;
    padding: 18px 22px;
    border-bottom: 3px solid #FED802;
  }
  .struktur-cropped-preview {
    width: 100%;
    aspect-ratio: 5.2 / 1;
    border-radius: 12px;
    border: 2px solid #046B26;
    background-repeat: no-repeat;
    background-color: #ffffff;
    box-shadow: 0 6px 16px rgba(2, 56, 20, 0.14);
    overflow: hidden;
  }
  .struktur-member-pill {
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #1e293b;
    border-radius: 999px;
    padding: 6px 13px;
    font-size: 0.78rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .struktur-member-pill:hover,
  .struktur-member-pill.is-active {
    background: #046B26;
    border-color: #046B26;
    color: #ffffff;
  }
</style>
@endpush

@section('content')
@include('layouts.frontend.components.breadcrumb-hero', [
    'pageKey' => 'struktur-organisasi',
    'heroClass' => 'about-hero'
])

@php
  $baganPath = $struktur?->url_struktur ?: 'uploads/struktur/struktur-penerbit-yapista.jpg';
  $baganFullPath = public_path($baganPath);
  $baganVer = file_exists($baganFullPath) ? filemtime($baganFullPath) : time();
  $baganUrl = file_exists($baganFullPath)
      ? asset($baganPath) . '?v=' . $baganVer
      : (str_starts_with($baganPath, 'storage/') ? route('book.media', ['path' => ltrim(substr($baganPath, 8), '/')]) : asset('uploads/struktur/struktur-penerbit-yapista.jpg') . '?v=' . $baganVer);

  // Koordinat persentase (%) presisi masing-masing 11 kartu putih (tanpa background hijau)
  $hotspotCoords = [
      ['top' => 18.40, 'left' => 35.65, 'width' => 28.50, 'height' => 6.15], // 1. Pelindung/Penasihat
      ['top' => 28.42, 'left' => 35.65, 'width' => 28.50, 'height' => 6.15], // 2. Pengarah Umum
      ['top' => 38.45, 'left' => 35.72, 'width' => 28.35, 'height' => 6.15], // 3. Penanggung Jawab
      ['top' => 48.48, 'left' => 35.65, 'width' => 28.50, 'height' => 6.15], // 4. Direktur/Kepala Penerbit
      ['top' => 58.62, 'left' => 3.15,  'width' => 28.32, 'height' => 6.15], // 5. Divisi Redaksi/Editorial
      ['top' => 58.62, 'left' => 35.48, 'width' => 28.85, 'height' => 6.15], // 6. Sekretaris
      ['top' => 58.62, 'left' => 68.08, 'width' => 28.60, 'height' => 6.10], // 7. Divisi Redaksi/Reviewer
      ['top' => 68.66, 'left' => 14.48, 'width' => 28.32, 'height' => 6.15], // 8. Divisi Produksi & Percetakan
      ['top' => 68.66, 'left' => 56.48, 'width' => 28.85, 'height' => 6.10], // 9. Divisi Pemasaran & Distribusi
      ['top' => 78.48, 'left' => 14.48, 'width' => 28.32, 'height' => 6.15], // 10. Administrasi
      ['top' => 78.58, 'left' => 56.48, 'width' => 28.85, 'height' => 6.10], // 11. Desain Website
  ];

  $orderedMembers = $pimpinans->values()->map(function ($p, $idx) use ($hotspotCoords) {
      $coord = $hotspotCoords[$idx] ?? ['top' => 18, 'left' => 35, 'width' => 30, 'height' => 7.6];
      return [
          'id' => $p->id,
          'index' => $idx,
          'nama' => $p->nama,
          'jabatan' => $p->jabatan,
          'biografi' => trim(strip_tags($p->biografi ?: 'Pengurus resmi Penerbit Yayasan Pendidikan Ibnu Sina Batam.')),
          'detail_url' => route('homepage.pimpinan.detail', $p->slug),
          'foto_url' => $p->foto ? $p->foto_url : null,
          'coord' => $coord,
      ];
  })->values();
@endphp

<section class="struktur-interactive-section">
  <div class="container">
    <div class="text-center mb-4" data-aos="fade-up">
      <span class="badge rounded-pill mb-2 px-3 py-2" style="background: rgba(4, 107, 38, 0.12); color: #046B26; font-weight: 700;">
        <i class="bi bi-diagram-3-fill me-1"></i> BAGAN STRUKTUR INTERAKTIF
      </span>
      <h1 class="fw-bold mb-2" style="font-size: clamp(1.55rem, 2.8vw, 2.2rem); color: #0f172a;">
        Struktur Penerbit &amp; Dewan Redaksi
      </h1>
      <p class="text-muted mb-0">
        Arahkan kursor atau klik salah satu kartu pada gambar struktur di bawah ini untuk melihat zoom kartu &amp; detail profil pengurus.
      </p>
    </div>

    <div class="row g-4 align-items-start">
      {{-- SISI KIRI: GAMBAR BAGAN STRUKTUR + HOTSPOT ZOOM --}}
      <div class="col-lg-8" data-aos="fade-right">
        <div class="struktur-stage-card">
          <div class="struktur-img-stage" id="strukturImgStage">
            <img src="{{ $baganUrl }}" alt="Struktur Penerbit Yayasan Pendidikan Ibnu Sina Batam" id="strukturMainImg">

            {{-- Overlay Zoom Lens untuk Kartu yang di-Hover / Klik --}}
            <div class="struktur-zoom-lens" id="strukturZoomLens"></div>

            {{-- Hotspot pada masing-masing kartu di gambar --}}
            @foreach($orderedMembers as $m)
              <button type="button"
                      class="struktur-hotspot {{ $loop->first ? 'is-active' : '' }}"
                      style="top: {{ $m['coord']['top'] }}%; left: {{ $m['coord']['left'] }}%; width: {{ $m['coord']['width'] }}%; height: {{ $m['coord']['height'] }}%;"
                      data-member-idx="{{ $m['index'] }}"
                      aria-label="{{ $m['jabatan'] }} — {{ $m['nama'] }}"
                      title="{{ $m['jabatan'] }}: {{ $m['nama'] }}">
              </button>
            @endforeach
          </div>

          {{-- Tombol Cepat Pilih Pengurus (Memudahkan Akses di HP & Desktop) --}}
          @if($orderedMembers->count() > 0)
          <div class="mt-3 pt-3 border-top">
            <div class="small text-muted fw-semibold mb-2">
              <i class="bi bi-cursor-fill text-success me-1"></i> Pilih langsung pengurus untuk zoom &amp; lihat detail:
            </div>
            <div class="d-flex flex-wrap gap-1">
              @foreach($orderedMembers as $m)
                <button type="button"
                        class="struktur-member-pill {{ $loop->first ? 'is-active' : '' }}"
                        data-pill-idx="{{ $m['index'] }}">
                  {{ $m['jabatan'] }}
                </button>
              @endforeach
            </div>
          </div>
          @endif
        </div>
      </div>

      {{-- SISI KANAN: MODAL / PANEL DETAIL PENGURUS --}}
      <div class="col-lg-4" data-aos="fade-left">
        @php $first = $orderedMembers->first(); @endphp
        <div class="struktur-detail-modal-card" id="strukturDetailPanel">
          <div class="struktur-detail-header d-flex align-items-center justify-content-between">
            <div>
              <span class="badge rounded-pill mb-1" style="background: #FED802; color: #023814; font-weight: 800; font-size: 0.7rem;" id="detailJabatanBadge">
                {{ $first['jabatan'] ?? 'Pengurus Penerbit' }}
              </span>
              <h5 class="fw-bold mb-0 text-white" style="font-size: 1.05rem;">Detail Profil Pengurus</h5>
            </div>
            <i class="bi bi-person-badge-fill fs-3" style="color: #FED802;"></i>
          </div>

          <div class="p-4">
            {{-- Zoom Preview Kartu dari Gambar Struktur --}}
            <div class="mb-3">
              <div class="small text-muted fw-semibold mb-1"><i class="bi bi-zoom-in text-success me-1"></i> Pratinjau Zoom Kartu:</div>
              <div class="struktur-cropped-preview" id="detailZoomPreview"></div>
            </div>

            <div class="mb-2">
              <div class="small text-muted">Nama Lengkap</div>
              <h4 class="fw-bold text-dark mb-1" id="detailNama" style="font-size: 1.15rem; line-height: 1.35;">
                {{ $first['nama'] ?? '-' }}
              </h4>
              <div class="small fw-semibold text-success" id="detailJabatan">
                <i class="bi bi-award-fill me-1"></i> {{ $first['jabatan'] ?? '-' }}
              </div>
            </div>

            <hr class="my-3">

            <div class="mb-4">
              <div class="small text-muted fw-semibold mb-1">Ringkasan Tugas &amp; Profil</div>
              <p class="small text-secondary mb-0" id="detailBiografi" style="line-height: 1.65;">
                {{ $first['biografi'] ?? 'Pilih salah satu kartu pada bagan struktur untuk melihat informasi detail pengurus.' }}
              </p>
            </div>

            <div class="d-grid gap-2">
              <a href="{{ $first['detail_url'] ?? '#' }}" id="detailLinkBtn" class="btn btn-success fw-bold py-2 rounded-pill shadow-sm" style="background: #046B26; border-color: #046B26;">
                <i class="bi bi-person-lines-fill me-1"></i> Lihat Halaman Detail Profil <i class="bi bi-arrow-right ms-1"></i>
              </a>
              <a href="{{ $baganUrl }}" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm rounded-pill">
                <i class="bi bi-arrows-fullscreen me-1"></i> Buka Bagan Ukuran Penuh
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const members = @json($orderedMembers);
  const baganUrl = @json($baganUrl);
  const stage = document.getElementById('strukturImgStage');
  const zoomLens = document.getElementById('strukturZoomLens');
  const detailPreview = document.getElementById('detailZoomPreview');
  const detailNama = document.getElementById('detailNama');
  const detailJabatan = document.getElementById('detailJabatan');
  const detailJabatanBadge = document.getElementById('detailJabatanBadge');
  const detailBiografi = document.getElementById('detailBiografi');
  const detailLinkBtn = document.getElementById('detailLinkBtn');

  if (!members || members.length === 0) return;

  function selectMember(idx, showOnImageZoom = true) {
    const m = members[idx];
    if (!m) return;

    // Update active states
    document.querySelectorAll('.struktur-hotspot').forEach(el => {
      el.classList.toggle('is-active', parseInt(el.dataset.memberIdx, 10) === idx);
    });
    document.querySelectorAll('.struktur-member-pill').forEach(el => {
      el.classList.toggle('is-active', parseInt(el.dataset.pillIdx, 10) === idx);
    });

    // Update Right-Side Detail Modal Panel
    if (detailNama) detailNama.textContent = m.nama;
    if (detailJabatan) detailJabatan.innerHTML = '<i class="bi bi-award-fill me-1"></i> ' + m.jabatan;
    if (detailJabatanBadge) detailJabatanBadge.textContent = m.jabatan;
    if (detailBiografi) detailBiografi.textContent = m.biografi;
    if (detailLinkBtn) detailLinkBtn.setAttribute('href', m.detail_url);

    // Hitung crop background-size & background-position presisi (X dan Y) agar hanya isi kartu putih
    const c = m.coord;
    const bgSizeX = (100 / c.width) * 100;
    const bgSizeY = (100 / c.height) * 100;
    const bgPosX = (c.left / (100 - c.width)) * 100;
    const bgPosY = (c.top / (100 - c.height)) * 100;

    if (detailPreview) {
      detailPreview.style.backgroundImage = `url('${baganUrl}')`;
      detailPreview.style.backgroundSize = `${bgSizeX.toFixed(2)}% ${bgSizeY.toFixed(2)}%`;
      detailPreview.style.backgroundPosition = `${bgPosX.toFixed(2)}% ${bgPosY.toFixed(2)}%`;
    }

    // Tampilkan Zoom Pop-out Card di atas gambar bagan saat hover/klik
    if (showOnImageZoom && zoomLens && stage) {
      const zoomFactor = 1.45;
      const zW = Math.min(48, c.width * zoomFactor);
      const zH = c.height * zoomFactor;
      let zLeft = c.left - (zW - c.width) / 2;
      let zTop = c.top - (zH - c.height) / 2;
      zLeft = Math.max(1, Math.min(99 - zW, zLeft));
      zTop = Math.max(1, Math.min(99 - zH, zTop));

      zoomLens.style.left = zLeft + '%';
      zoomLens.style.top = zTop + '%';
      zoomLens.style.width = zW + '%';
      zoomLens.style.height = zH + '%';
      zoomLens.style.backgroundImage = `url('${baganUrl}')`;
      zoomLens.style.backgroundSize = `${bgSizeX.toFixed(2)}% ${bgSizeY.toFixed(2)}%`;
      zoomLens.style.backgroundPosition = `${bgPosX.toFixed(2)}% ${bgPosY.toFixed(2)}%`;
      zoomLens.classList.add('show');
    }
  }

  // Hover & Click pada Hotspot di Gambar
  document.querySelectorAll('.struktur-hotspot').forEach(btn => {
    const idx = parseInt(btn.dataset.memberIdx, 10);
    btn.addEventListener('mouseenter', () => selectMember(idx, true));
    btn.addEventListener('click', () => selectMember(idx, true));
  });

  // Sembunyikan lensa zoom saat kursor keluar dari area gambar (tetap pertahankan panel kanan!)
  if (stage && zoomLens) {
    stage.addEventListener('mouseleave', () => {
      zoomLens.classList.remove('show');
    });
  }

  // Klik pill cepat di bawah gambar
  document.querySelectorAll('.struktur-member-pill').forEach(btn => {
    const idx = parseInt(btn.dataset.pillIdx, 10);
    btn.addEventListener('click', () => selectMember(idx, true));
  });

  // Inisialisasi preview kartu pertama di panel kanan
  selectMember(0, false);
});
</script>
@endpush
