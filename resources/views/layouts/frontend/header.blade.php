<!-- ═══════════════════════════════════════════════
     NAVBAR HEADER UTAMA — PENERBIT YAPISTA IBNU SINA
═══════════════════════════════════════════════ -->
<nav class="navbar navbar-expand-xl navbar-main sticky-top">
  <div class="container-fluid px-lg-3 px-xl-3 px-xxl-4">
    <!-- Logo Penerbit Yapista Ibnu Sina -->
    <a class="navbar-brand navbar-brand-custom me-2 me-xl-3" href="{{ route('homepage') }}">
      <img src="{{ $tampilan->header->logo_url ?? asset('assets/img/logoyapista.png') }}" alt="Logo {{ $tampilan->header->judul ?? 'Penerbit Yapista Ibnu Sina' }}" class="brand-logo-img">
      <span class="d-flex flex-column justify-content-center ms-2">
        <span class="brand-title-main">{{ $tampilan->header->judul ?? 'PENERBIT YAPISTA IBNU SINA' }}</span>
        @if(!empty($tampilan->header->subjudul))
          <span class="brand-subtitle">{{ $tampilan->header->subjudul }}</span>
        @endif
      </span>
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav mx-auto gap-1 align-items-center">
        <!-- Beranda -->
        @if($tampilan->header->nav_visible['beranda'] ?? true)
        <li class="nav-item">
          <a href="{{ route('homepage') }}" class="nav-link nav-link-custom {{ request()->routeIs('homepage') ? 'active' : '' }}">{{ $tampilan->header->nav_labels['beranda'] ?? 'Beranda' }}</a>
        </li>
        @endif

        <!-- Profil Dropdown -->
        @if($tampilan->header->nav_visible['profil'] ?? true)
        <li class="nav-item dropdown">
          <a class="nav-link nav-link-custom dropdown-toggle {{ request()->routeIs('homepage.tentang') || request()->routeIs('homepage.sambutan*') || request()->routeIs('homepage.visi-misi') || request()->routeIs('homepage.struktur-organisasi*') || request()->routeIs('homepage.pimpinan*') || request()->routeIs('homepage.profil-pimpinan*') || request()->routeIs('homepage.sejarah') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            {{ $tampilan->header->nav_labels['profil'] ?? 'Profil' }} <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-custom">
            <li><a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.tentang') ? 'active' : '' }}" href="{{ route('homepage.tentang') }}"><i class="bi bi-building"></i> Tentang Penerbit</a></li>
            <li><a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.visi-misi') ? 'active' : '' }}" href="{{ route('homepage.visi-misi') }}"><i class="bi bi-bullseye"></i> Visi &amp; Misi</a></li>
            <li><a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.sambutan*') ? 'active' : '' }}" href="{{ route('homepage.sambutan-rektor') }}"><i class="bi bi-person-badge"></i> Sambutan Pimpinan</a></li>
            <li><a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.struktur-organisasi*') || request()->routeIs('homepage.pimpinan*') || request()->routeIs('homepage.profil-pimpinan*') ? 'active' : '' }}" href="{{ route('homepage.struktur-organisasi') }}"><i class="bi bi-diagram-3"></i> Struktur &amp; Dewan Redaksi</a></li>
            <li><a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.sejarah') ? 'active' : '' }}" href="{{ route('homepage.sejarah') }}"><i class="bi bi-hourglass-split"></i> Sejarah &amp; Legalitas IKAPI</a></li>
          </ul>
        </li>
        @endif

        <!-- Katalog Buku Dropdown -->
        @if($tampilan->header->nav_visible['katalog'] ?? true)
        <li class="nav-item dropdown">
          <a class="nav-link nav-link-custom dropdown-toggle {{ request()->routeIs('homepage.katalog') || request()->routeIs('homepage.buku.*') ? 'active' : '' }}" href="{{ route('homepage.katalog') }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            {{ $tampilan->header->nav_labels['katalog'] ?? 'Katalog Buku' }} <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-custom">
            <li><a class="dropdown-item dropdown-item-custom fw-semibold" href="{{ route('homepage.katalog') }}"><i class="bi bi-grid-fill text-success"></i> Semua Katalog Buku</a></li>
            <li><hr class="dropdown-divider my-1"></li>
            <li><a class="dropdown-item dropdown-item-custom" href="{{ route('homepage.katalog', ['kategori' => 'buku-ajar']) }}"><i class="bi bi-journal-bookmark"></i> Buku Ajar</a></li>
            <li><a class="dropdown-item dropdown-item-custom" href="{{ route('homepage.katalog', ['kategori' => 'buku-referensi']) }}"><i class="bi bi-book-half"></i> Buku Referensi</a></li>
            <li><a class="dropdown-item dropdown-item-custom" href="{{ route('homepage.katalog', ['kategori' => 'monograf']) }}"><i class="bi bi-file-earmark-text"></i> Monograf</a></li>
            <li><a class="dropdown-item dropdown-item-custom" href="{{ route('homepage.katalog', ['kategori' => 'book-chapter']) }}"><i class="bi bi-collection"></i> Book Chapter</a></li>
            <li><a class="dropdown-item dropdown-item-custom" href="{{ route('homepage.katalog', ['format' => 'ebook']) }}"><i class="bi bi-tablet text-primary"></i> Koleksi E-Book (PDF)</a></li>
          </ul>
        </li>
        @endif

        <!-- Layanan & Penulis Dropdown -->
        @if($tampilan->header->nav_visible['penulis'] ?? true)
        <li class="nav-item dropdown">
          <a class="nav-link nav-link-custom dropdown-toggle {{ request()->routeIs('homepage.paket-penerbitan') || request()->routeIs('homepage.template-dokumen') || request()->routeIs('homepage.unduhan*') || request()->routeIs('homepage.faq') || request()->routeIs('homepage.testimoni*') || request()->routeIs('homepage.kerjasama') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            {{ $tampilan->header->nav_labels['penulis'] ?? 'Untuk Penulis' }} <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-custom">
            <li><a class="dropdown-item dropdown-item-custom fw-semibold {{ request()->routeIs('homepage.paket-penerbitan') ? 'active' : '' }}" href="{{ route('homepage.paket-penerbitan') }}"><i class="bi bi-stars text-success"></i> Paket Penerbitan</a></li>
            <li><a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.template-dokumen') ? 'active' : '' }}" href="{{ route('homepage.template-dokumen') }}"><i class="bi bi-file-earmark-word"></i> Template &amp; Panduan Naskah</a></li>
            <li><a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.unduhan*') ? 'active' : '' }}" href="{{ route('homepage.unduhan') }}"><i class="bi bi-cloud-download"></i> Unduhan Berkas Penerbit</a></li>
            <li><a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.testimoni*') ? 'active' : '' }}" href="{{ route('homepage.testimoni') }}"><i class="bi bi-chat-quote"></i> Review</a></li>
            <li><a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.kerjasama') ? 'active' : '' }}" href="{{ route('homepage.kerjasama') }}"><i class="bi bi-buildings"></i> Mitra &amp; Institusi</a></li>
            <li><a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.faq') ? 'active' : '' }}" href="{{ route('homepage.faq') }}"><i class="bi bi-question-circle"></i> FAQ Penerbitan</a></li>
          </ul>
        </li>
        @endif

        <!-- Berita & Informasi Dropdown -->
        @if($tampilan->header->nav_visible['informasi'] ?? true)
        <li class="nav-item dropdown">
          <a class="nav-link nav-link-custom dropdown-toggle {{ request()->routeIs('homepage.news*') || request()->routeIs('homepage.pengumuman-agenda*') || request()->routeIs('homepage.galeri*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            {{ $tampilan->header->nav_labels['informasi'] ?? 'Informasi' }} <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-custom">
            <li><a class="dropdown-item dropdown-item-custom" href="{{ route('homepage.news') }}"><i class="bi bi-newspaper"></i> Berita &amp; Artikel</a></li>
            <li><a class="dropdown-item dropdown-item-custom" href="{{ route('homepage.pengumuman-agenda', ['tipe' => 'pengumuman']) }}"><i class="bi bi-megaphone"></i> Pengumuman &amp; Call for Chapter</a></li>
            <li><a class="dropdown-item dropdown-item-custom" href="{{ route('homepage.pengumuman-agenda', ['tipe' => 'agenda']) }}"><i class="bi bi-calendar-event"></i> Agenda &amp; Bedah Buku</a></li>
          </ul>
        </li>
        @endif

        <!-- Cek Pesanan -->
        @if($tampilan->header->nav_visible['pesanan'] ?? true)
        <li class="nav-item">
          <a href="{{ route('homepage.pesanan.track') }}" class="nav-link nav-link-custom {{ request()->routeIs('homepage.pesanan.*') ? 'active' : '' }}">{{ $tampilan->header->nav_labels['pesanan'] ?? 'Cek Pesanan' }}</a>
        </li>
        @endif

        <!-- Kontak -->
        @if($tampilan->header->nav_visible['kontak'] ?? true)
        <li class="nav-item">
          <a href="{{ route('homepage.kontak') }}" class="nav-link nav-link-custom {{ request()->routeIs('homepage.kontak') ? 'active' : '' }}">{{ $tampilan->header->nav_labels['kontak'] ?? 'Kontak' }}</a>
        </li>
        @endif

        <!-- Pilih Bahasa Dropdown (Di Samping Menu Kontak) -->
        @if(($tampilan->header->lang_visible ?? true) && isset($bahasaList) && $bahasaList->count() > 0)
        <li class="nav-item dropdown uis-lang-nav-item">
          <a class="nav-link nav-link-custom dropdown-toggle uis-lang-toggle" 
             href="#" 
             role="button" 
             data-bs-toggle="dropdown" 
             aria-expanded="false" 
             id="dropdownLangSelect" 
             title="Pilih Bahasa / Select Language">
            <img src="{{ $defaultBahasa?->flag_url ?? asset('assets/img/flags/id.png') }}" 
                 id="uisCurrentFlagImg" 
                 alt="Bendera" 
                 class="uis-flag-img-main" 
                 width="22" 
                 height="15"
                 onerror="this.onerror=null; this.src='{{ asset('assets/img/flags/id.png') }}';">
            <span class="uis-lang-name d-none d-xxl-inline" id="uisCurrentName">{{ $defaultBahasa->nama ?? 'Bahasa Indonesia' }}</span>
            <span class="uis-lang-name d-inline d-xxl-none" id="uisCurrentShort">{{ $defaultBahasa ? (str_contains($defaultBahasa->nama, ' ') ? explode(' ', $defaultBahasa->nama)[1] ?? $defaultBahasa->nama : $defaultBahasa->nama) : 'Indonesia' }}</span>
            <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-custom dropdown-menu-end uis-lang-menu shadow-lg" aria-labelledby="dropdownLangSelect">
            <li class="px-3 py-1 dropdown-header text-muted text-uppercase fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">
              <i class="bi bi-translate me-1"></i> Select Language
            </li>
            @foreach($bahasaList as $lang)
              <li>
                <a class="dropdown-item dropdown-item-custom uis-lang-item justify-content-between" 
                   href="javascript:void(0)" 
                   onclick="uisChangeLanguage('{{ $lang->kode }}', '{{ addslashes($lang->nama) }}', '{{ $lang->flag_url }}')"
                   data-code="{{ $lang->kode }}"
                   data-name="{{ $lang->nama }}"
                   data-flag="{{ $lang->flag_url }}">
                  <span class="d-flex align-items-center gap-2">
                    <img src="{{ $lang->flag_url }}" 
                         alt="{{ $lang->nama }}" 
                         class="uis-flag-img" 
                         width="22" 
                         height="15"
                         onerror="this.onerror=null; this.src='{{ asset('assets/img/flags/id.png') }}';">
                    <span class="uis-lang-text">{{ $lang->nama }}</span>
                  </span>
                  <i class="bi bi-check2 text-success fw-bold uis-check-icon {{ ($lang->is_default) ? '' : 'd-none' }}" id="check-lang-{{ $lang->kode }}"></i>
                </a>
              </li>
            @endforeach
          </ul>
        </li>
        @endif
      </ul>

      <!-- CTA Buttons: Keranjang + Login -->
      @php
        $cartCount = collect(session('book_cart', []))->sum('qty');
      @endphp
      <div class="d-flex align-items-center gap-2 mt-3 mt-xl-0">
        @if($tampilan->header->cart_visible ?? true)
        <a href="{{ route('homepage.cart') }}" class="btn-portal-nav position-relative" title="Keranjang Belanja" style="padding: 8px 13px;">
          <i class="bi bi-cart3"></i>
          @if($cartCount > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.68rem;">{{ $cartCount }}</span>
          @endif
        </a>
        @endif
        @if($tampilan->header->pmb_visible ?? false)
        <a href="{{ $tampilan->header->pmb_url }}" class="btn-portal-nav">{{ $tampilan->header->pmb_label ?? 'PMB' }}</a>
        @endif
        @if($tampilan->header->login_visible ?? true)
        <a href="{{ route('login') }}" class="btn-portal-nav" title="Login Portal">
          <i class="bi bi-box-arrow-in-right"></i>
          <span>{{ $tampilan->header->login_label ?? 'Login' }}</span>
        </a>
        @endif
      </div>
    </div>
  </div>
</nav>
