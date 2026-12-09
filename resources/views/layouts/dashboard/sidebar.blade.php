  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

      <ul class="sidebar-nav" id="sidebar-nav">

          <!-- 1. Dashboard -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('dashboard') ? '' : 'collapsed' }}" href="{{ route('dashboard') }}">
                  <i class="bi bi-grid"></i>
                  <span>Dashboard</span>
              </a>
          </li><!-- End Dashboard Nav -->

          @php
              $currentUser = Auth::user();
              $isAdmin = $currentUser?->isAdmin();
              $isPenulis = $currentUser?->hasExactRole('penulis');
          @endphp

          @if($isAdmin || $isPenulis)
          <!-- 2. Beranda (Konten Beranda) -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('banner.*') || Route::is('layanan-terkait.*') || Route::is('ikapi-setting.*') || Route::is('social-media.*') ? '' : 'collapsed' }}" data-bs-target="#beranda-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-house-door"></i><span>Beranda</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="beranda-nav" class="nav-content collapse {{ Route::is('banner.*') || Route::is('layanan-terkait.*') || Route::is('ikapi-setting.*') || Route::is('social-media.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('banner.index') }}" class="{{ Route::is('banner.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Banner Hero</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('layanan-terkait.index') }}" class="{{ Route::is('layanan-terkait.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Buku Terbaru</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('ikapi-setting.index') }}" class="{{ Route::is('ikapi-setting.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Tanda Anggota IKAPI</span>
                      </a>
                  </li>
                  @if($isAdmin)
                  <li>
                      <a href="{{ route('social-media.index', ['kategori' => 'universitas']) }}" class="{{ Route::is('social-media.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Media Sosial</span>
                      </a>
                  </li>
                  @endif
              </ul>
          </li>
          @endif

          @if($isAdmin)

          <!-- 3. Profil (Sesuai Dropdown Profil di Frontend) -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('about.*') || Route::is('visimisi.*') || Route::is('sambutan-dekan.*') || Route::is('sambutan-rektor.*') || Route::is('struktur-organisasi.*') || Route::is('milestone.*') ? '' : 'collapsed' }}" data-bs-target="#profil-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-building"></i><span>Profil</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="profil-nav" class="nav-content collapse {{ Route::is('about.*') || Route::is('visimisi.*') || Route::is('sambutan-dekan.*') || Route::is('sambutan-rektor.*') || Route::is('struktur-organisasi.*') || Route::is('milestone.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('about.index') }}" class="{{ Route::is('about.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Tentang Penerbit</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('visimisi.index') }}" class="{{ Route::is('visimisi.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Visi &amp; Misi</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('sambutan-rektor.index') }}" class="{{ Route::is('sambutan-dekan.*') || Route::is('sambutan-rektor.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Sambutan Pimpinan</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('struktur-organisasi.index') }}" class="{{ Route::is('struktur-organisasi.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Struktur &amp; Dewan Redaksi</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('milestone.index') }}" class="{{ Route::is('milestone.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Sejarah &amp; Legalitas IKAPI</span>
                      </a>
                  </li>
              </ul>
          </li>
          @endif

          @if($isAdmin || $isPenulis)
          @php
              $pendingOrdersCount = 0;
              if ($isAdmin && \Illuminate\Support\Facades\Schema::hasTable('orders')) {
                  $pendingOrdersCount = \App\Models\Order::whereIn('status', ['menunggu_pembayaran', 'menunggu_verifikasi'])->count();
              }
          @endphp
          <!-- 4. Katalog Buku & E-Commerce (Sesuai Dropdown Katalog Buku di Frontend) -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('books.*') || Route::is('book-category.*') || Route::is('orders.*') || Route::is('store-setting.*') ? '' : 'collapsed' }}" data-bs-target="#katalog-buku-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-book-half"></i><span>Buku</span>
                  @if($pendingOrdersCount > 0)
                      <span class="badge bg-danger rounded-pill ms-2">{{ $pendingOrdersCount }}</span>
                  @endif
                  <i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="katalog-buku-nav" class="nav-content collapse {{ Route::is('books.*') || Route::is('book-category.*') || Route::is('orders.*') || Route::is('store-setting.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('books.index') }}" class="{{ Route::is('books.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Katalog Buku &amp; E-Book</span>
                      </a>
                  </li>
                  @if($isAdmin)
                  <li>
                      <a href="{{ route('book-category.index') }}" class="{{ Route::is('book-category.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Kategori Buku</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('orders.index') }}" class="{{ Route::is('orders.*') ? 'active' : '' }} d-flex align-items-center justify-content-between pe-3">
                          <span><i class="bi bi-circle"></i><span>Pesanan &amp; Transaksi</span></span>
                          @if($pendingOrdersCount > 0)
                              <span class="badge bg-danger rounded-pill">{{ $pendingOrdersCount }}</span>
                          @endif
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('store-setting.index') }}" class="{{ Route::is('store-setting.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Pengaturan Toko</span>
                      </a>
                  </li>
                  @endif
              </ul>
          </li>

          <!-- 4B. Alur Penerbitan (Tepat di Bawah Katalog Buku) -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('alur-penerbitan.*') ? '' : 'collapsed' }}" href="{{ route('alur-penerbitan.index') }}">
                  <i class="bi bi-diagram-2"></i>
                  <span>Alur Penerbitan</span>
              </a>
          </li>
          @endif

          @if($isAdmin || $isPenulis)
          <!-- 5. Untuk Penulis (100% Sesuai Urutan Dropdown Untuk Penulis di Frontend) -->
          @php
              $penulisNavActive = Route::is('paket-penerbitan.*') || Route::is('template-dokumen.*') || Route::is('unduhan.*') || Route::is('testimonial.*') || Route::is('partner.*') || Route::is('faq.*');
          @endphp
          <li class="nav-item">
              <a class="nav-link {{ $penulisNavActive ? '' : 'collapsed' }}" data-bs-target="#penulis-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-feather"></i><span>Untuk Penulis</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="penulis-nav" class="nav-content collapse {{ $penulisNavActive ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  @if($isAdmin)
                  <li>
                      <a href="{{ route('paket-penerbitan.index') }}" class="{{ Route::is('paket-penerbitan.*') ? 'active' : '' }}">
                          <i class="bi bi-stars"></i><span>Paket Penerbitan</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('template-dokumen.index') }}" class="{{ Route::is('template-dokumen.*') ? 'active' : '' }}">
                          <i class="bi bi-file-earmark-word"></i><span>Template &amp; Panduan Naskah</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('unduhan.index') }}" class="{{ Route::is('unduhan.*') ? 'active' : '' }}">
                          <i class="bi bi-cloud-download"></i><span>Unduhan Berkas Penerbit</span>
                      </a>
                  </li>
                  @endif
                  <li>
                      <a href="{{ route('testimonial.index') }}" class="{{ Route::is('testimonial.*') ? 'active' : '' }}">
                          <i class="bi bi-chat-quote"></i><span>Review</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('partner.index') }}" class="{{ Route::is('partner.*') ? 'active' : '' }}">
                          <i class="bi bi-buildings"></i><span>Mitra &amp; Institusi</span>
                      </a>
                  </li>
                  @if($isAdmin)
                  <li>
                      <a href="{{ route('faq.index') }}" class="{{ Route::is('faq.*') ? 'active' : '' }}">
                          <i class="bi bi-question-circle"></i><span>FAQ Penerbitan</span>
                      </a>
                  </li>
                  @endif
              </ul>
          </li>

          <!-- 6. Informasi (Sesuai Dropdown Informasi di Frontend) -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('news.*') || Route::is('pengumuman-agenda.*') ? '' : 'collapsed' }}" data-bs-target="#informasi-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-newspaper"></i><span>Informasi</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="informasi-nav" class="nav-content collapse {{ Route::is('news.*') || Route::is('pengumuman-agenda.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('news.index') }}" class="{{ Route::is('news.index') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Berita &amp; Artikel</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('news.create') }}" class="{{ Route::is('news.create') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Tulis Berita / Artikel</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('pengumuman-agenda.index') }}" class="{{ Route::is('pengumuman-agenda.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Pengumuman &amp; Agenda</span>
                      </a>
                  </li>
              </ul>
          </li>
          @endif

          @if($isAdmin)
          <!-- 7. Kontak (Sesuai Menu Kontak di Frontend) -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('contact.*') ? '' : 'collapsed' }}" href="{{ route('contact.index') }}">
                  <i class="bi bi-telephone"></i>
                  <span>Kontak</span>
              </a>
          </li>
          @endif

          <li class="nav-heading">Pengaturan &amp; Administrator</li>

          <li class="nav-item">
              <a class="nav-link {{ Route::is('user.my-profile') || Route::is('profil.*') ? '' : 'collapsed' }}" href="{{ route('user.my-profile') }}">
                  <i class="bi bi-person"></i>
                  <span>Profil Akun</span>
              </a>
          </li>

          @if($isAdmin)
          <li class="nav-item">
              <a class="nav-link {{ Route::is('bahasa.*') ? '' : 'collapsed' }}" href="{{ route('bahasa.index') }}">
                  <i class="bi bi-translate"></i>
                  <span>Pengaturan Bahasa</span>
              </a>
          </li>

          <li class="nav-item">
              <a class="nav-link {{ Route::is('user.*') && !Route::is('user.my-profile') ? '' : 'collapsed' }}" href="{{ route('user.index') }}">
                  <i class="bi bi-people"></i>
                  <span>Manajemen Pengguna</span>
              </a>
          </li>

          <li class="nav-item">
              @php
                  $settingsRouteActive = Route::is('theme.*') || Route::is('tampilan.*') || Route::is('auth-settings.*') || Route::is('navbar-settings.*') || Route::is('breadcrumb-setting.*') || Route::is('wa-admin.*');
              @endphp
              <a class="nav-link {{ $settingsRouteActive ? '' : 'collapsed' }}" data-bs-target="#settings-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-gear-fill"></i>
                  <span>Pengaturan</span>
                  <i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="settings-nav" class="nav-content collapse {{ $settingsRouteActive ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('theme.index') }}" class="{{ Route::is('theme.*') || Route::is('tampilan.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Warna &amp; Tata Letak</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('auth-settings.index') }}" class="{{ Route::is('auth-settings.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Pengaturan Login</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('navbar-settings.index') }}" class="{{ Route::is('navbar-settings.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Pengaturan Navbar</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('breadcrumb-setting.index') }}" class="{{ Route::is('breadcrumb-setting.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Pengaturan Breadcrumb</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('wa-admin.index') }}" class="{{ Route::is('wa-admin.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Pengaturan WA Admin</span>
                      </a>
                  </li>
              </ul>
          </li>

          <li class="nav-item">
              <a class="nav-link {{ Route::is('backup.*') ? '' : 'collapsed' }}" href="{{ route('backup.index') }}">
                  <i class="bi bi-database-check"></i>
                  <span>Backup Database &amp; Storage</span>
              </a>
          </li>
          @endif

      </ul>

  </aside>
