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

          @if(!$isAdmin && $isPenulis)
          <!-- Banner Hero untuk Penulis -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('banner.*') ? '' : 'collapsed' }}" href="{{ route('banner.index') }}">
                  <i class="bi bi-images"></i>
                  <span>Banner Hero</span>
              </a>
          </li>
          <!-- Buku Terbaru (Tepat di Bawah Banner Hero) -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('layanan-terkait.*') ? '' : 'collapsed' }}" href="{{ route('layanan-terkait.index') }}">
                  <i class="bi bi-journal-bookmark-fill"></i>
                  <span>Buku Terbaru</span>
              </a>
          </li>
          @endif

          @if($isAdmin)
          <!-- 2. Beranda (Konten Beranda) -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('banner.*') || Route::is('layanan-terkait.*') || Route::is('social-media.*') ? '' : 'collapsed' }}" data-bs-target="#beranda-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-house-door"></i><span>Beranda</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="beranda-nav" class="nav-content collapse {{ Route::is('banner.*') || Route::is('layanan-terkait.*') || Route::is('social-media.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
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
                      <a href="{{ route('social-media.index', ['kategori' => 'universitas']) }}" class="{{ Route::is('social-media.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Media Sosial</span>
                      </a>
                  </li>
              </ul>
          </li>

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
          <!-- 4. Katalog Buku & E-Commerce (Sesuai Dropdown Katalog Buku di Frontend) -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('books.*') || Route::is('book-category.*') || Route::is('orders.*') ? '' : 'collapsed' }}" data-bs-target="#katalog-buku-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-book-half"></i><span>Katalog Buku</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="katalog-buku-nav" class="nav-content collapse {{ Route::is('books.*') || Route::is('book-category.*') || Route::is('orders.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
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
                      <a href="{{ route('orders.index') }}" class="{{ Route::is('orders.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Pesanan &amp; Transaksi</span>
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

          @if($isAdmin)
          <!-- 5. Untuk Penulis (Sesuai Dropdown Untuk Penulis di Frontend) -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('template-dokumen.*') || Route::is('unduhan.*') || Route::is('partner.*') || Route::is('faq.*') ? '' : 'collapsed' }}" data-bs-target="#penulis-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-feather"></i><span>Untuk Penulis</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="penulis-nav" class="nav-content collapse {{ Route::is('template-dokumen.*') || Route::is('unduhan.*') || Route::is('partner.*') || Route::is('faq.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('template-dokumen.index') }}" class="{{ Route::is('template-dokumen.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Template &amp; Panduan Naskah</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('unduhan.index') }}" class="{{ Route::is('unduhan.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Unduhan Berkas Penerbit</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('partner.index') }}" class="{{ Route::is('partner.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Mitra &amp; Institusi</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('faq.index') }}" class="{{ Route::is('faq.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>FAQ Penerbitan</span>
                      </a>
                  </li>
              </ul>
          </li>
          @endif

          @if($isAdmin || $isPenulis)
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

          <!-- 6B. Review Pembeli (Tepat di Bawah Menu Informasi) -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('testimonial.*') ? '' : 'collapsed' }}" href="{{ route('testimonial.index') }}">
                  <i class="bi bi-chat-square-quote"></i>
                  <span>Review Pembeli</span>
              </a>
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
              <a class="nav-link {{ Route::is('breadcrumb-setting.*') ? '' : 'collapsed' }}" href="{{ route('breadcrumb-setting.index') }}">
                  <i class="bi bi-signpost-2"></i>
                  <span>Pengaturan Breadcrumb</span>
              </a>
          </li>

          <li class="nav-item">
              <a class="nav-link {{ Route::is('theme.*') ? '' : 'collapsed' }}" href="{{ route('theme.index') }}">
                  <i class="bi bi-palette-fill"></i>
                  <span>Warna Frontend &amp; Admin</span>
              </a>
          </li>

          <li class="nav-item">
              <a class="nav-link {{ Route::is('bahasa.*') ? '' : 'collapsed' }}" href="{{ route('bahasa.index') }}">
                  <i class="bi bi-translate"></i>
                  <span>Pengaturan Bahasa</span>
              </a>
          </li>

          <li class="nav-item">
              <a class="nav-link {{ Route::is('wa-admin.*') ? '' : 'collapsed' }}" href="{{ route('wa-admin.index') }}">
                  <i class="bi bi-whatsapp"></i>
                  <span>Pengaturan WA Admin</span>
              </a>
          </li>

          <li class="nav-item">
              <a class="nav-link {{ Route::is('user.*') && !Route::is('user.my-profile') ? '' : 'collapsed' }}" href="{{ route('user.index') }}">
                  <i class="bi bi-people"></i>
                  <span>Manajemen Pengguna</span>
              </a>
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
