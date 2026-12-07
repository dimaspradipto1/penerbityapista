  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

      <ul class="sidebar-nav" id="sidebar-nav">

          <!-- 1. Beranda / Dashboard -->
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
              $isOrganisasi = $currentUser?->hasExactRole('organisasi');
          @endphp

          @if($isAdmin)
          <!-- 1B. Toko & Katalog Buku (E-Commerce Penerbit) -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('books.*') || Route::is('book-category.*') || Route::is('orders.*') ? '' : 'collapsed' }}" data-bs-target="#toko-buku-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-book-half"></i><span>Katalog & Penjualan Buku</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="toko-buku-nav" class="nav-content collapse {{ Route::is('books.*') || Route::is('book-category.*') || Route::is('orders.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('books.index') }}" class="{{ Route::is('books.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Katalog Buku & E-Book</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('book-category.index') }}" class="{{ Route::is('book-category.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Kategori Buku</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('orders.index') }}" class="{{ Route::is('orders.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Pesanan & Transaksi</span>
                      </a>
                  </li>
              </ul>
          </li>

          <!-- 2. Konten Beranda / Landing Page (Urutan Sesuai Tampilan Beranda dari Atas ke Bawah) -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('banner.*') || Route::is('faculty-stat.*') || Route::is('feature.*') || Route::is('pmb-setting.*') || Route::is('sarana.*') || Route::is('layanan-terkait.*') || (Route::is('social-media.*') && request('kategori') !== 'humas') ? '' : 'collapsed' }}" data-bs-target="#beranda-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-layout-text-window-reverse"></i><span>Konten Beranda</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="beranda-nav" class="nav-content collapse {{ Route::is('banner.*') || Route::is('faculty-stat.*') || Route::is('feature.*') || Route::is('pmb-setting.*') || Route::is('sarana.*') || Route::is('layanan-terkait.*') || (Route::is('social-media.*') && request('kategori') !== 'humas') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('banner.index') }}" class="{{ Route::is('banner.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Banner Hero</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('feature.index') }}" class="{{ Route::is('feature.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Keunggulan Beranda</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('faculty-stat.index') }}" class="{{ Route::is('faculty-stat.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Statistik Universitas</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('pmb-setting.index') }}" class="{{ Route::is('pmb-setting.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Banner PMB & Pendaftaran</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('sarana.index') }}" class="{{ Route::is('sarana.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Sarana Kampus</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('social-media.index', ['kategori' => 'universitas']) }}" class="{{ Route::is('social-media.*') && request('kategori') !== 'humas' ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Media Sosial Universitas</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('layanan-terkait.index') }}" class="{{ Route::is('layanan-terkait.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Layanan Terkait</span>
                      </a>
                  </li>
              </ul>
          </li>
          @endif

          @if($isAdmin)
          <!-- 3. Profil (Sesuai Urutan & Dropdown Header) -->
          <li class="nav-item">
            <a class="nav-link {{ Route::is('about.*') || Route::is('visimisi.*') || Route::is('sambutan-dekan.*') || Route::is('sambutan-rektor.*') || Route::is('struktur-organisasi.*') || Route::is('milestone.*') ? '' : 'collapsed' }}" data-bs-target="#profil-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-building"></i><span>Profil</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="profil-nav" class="nav-content collapse {{ Route::is('about.*') || Route::is('visimisi.*') || Route::is('sambutan-dekan.*') || Route::is('sambutan-rektor.*') || Route::is('struktur-organisasi.*') || Route::is('milestone.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
              <li>
                <a href="{{ route('about.index') }}" class="{{ Route::is('about.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Tentang Penerbit Yapista Ibnu Sina</span>
                </a>
              </li>
              <li>
                <a href="{{ route('visimisi.index') }}" class="{{ Route::is('visimisi.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Visi & Misi</span>
                </a>
              </li>
              <li>
                <a href="{{ route('sambutan-rektor.index') }}" class="{{ Route::is('sambutan-dekan.*') || Route::is('sambutan-rektor.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Sambutan Rektor</span>
                </a>
              </li>
              <li>
                <a href="{{ route('struktur-organisasi.index') }}" class="{{ Route::is('struktur-organisasi.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Profil dan Struktur Pimpinan</span>
                </a>
              </li>
              <li>
                <a href="{{ route('milestone.index') }}" class="{{ Route::is('milestone.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Sejarah Universitas</span>
                </a>
              </li>
            </ul>
          </li>


          <!-- 4. Fakultas (Sesuai Urutan Header Navbar, Langsung tanpa Dropdown) -->
          <li class="nav-item">
            <a class="nav-link {{ Route::is('program-studi.*') ? '' : 'collapsed' }}" href="{{ route('program-studi.index') }}">
              <i class="bi bi-mortarboard"></i><span>Fakultas</span>
            </a>
          </li>

          <!-- 5. Kemahasiswaan (Sesuai Urutan Header) -->
          <li class="nav-item">
            <a class="nav-link {{ Route::is('beasiswa.*') || Route::is('organisasi-mahasiswa.*') || Route::is('gallery.*') || Route::is('testimonial.*') ? '' : 'collapsed' }}" data-bs-target="#kemahasiswaan-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-people"></i><span>Kemahasiswaan</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="kemahasiswaan-nav" class="nav-content collapse {{ Route::is('beasiswa.*') || Route::is('organisasi-mahasiswa.*') || Route::is('gallery.*') || Route::is('testimonial.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
              <li>
                <a href="{{ route('beasiswa.admin') }}" class="{{ Route::is('beasiswa.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Program Beasiswa</span>
                </a>
              </li>
              <li>
                <a href="{{ route('organisasi-mahasiswa.index') }}" class="{{ Route::is('organisasi-mahasiswa.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Organisasi Mahasiswa</span>
                </a>
              </li>
              <li>
                <a href="{{ route('gallery.index') }}" class="{{ Route::is('gallery.index') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Galeri Dokumentasi</span>
                </a>
              </li>
              <li>
                <a href="{{ route('gallery.create') }}" class="{{ Route::is('gallery.create') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Upload Dokumentasi</span>
                </a>
              </li>
              <li>
                <a href="{{ route('testimonial.index') }}" class="{{ Route::is('testimonial.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Alumni & Testimoni</span>
                </a>
              </li>
            </ul>
          </li>

          <!-- 6. Publikasi (Sesuai Urutan Header) -->
          <li class="nav-item">
            <a class="nav-link {{ Route::is('publikasi.*') ? '' : 'collapsed' }}" href="{{ route('publikasi.index') }}">
              <i class="bi bi-file-earmark-medical"></i><span>Publikasi</span>
            </a>
          </li>
          @elseif($isOrganisasi)
          <!-- Menu Khusus Role Organisasi Mahasiswa -->
          <li class="nav-item">
            <a class="nav-link {{ Route::is('organisasi-mahasiswa.*') ? '' : 'collapsed' }}" href="{{ route('organisasi-mahasiswa.index') }}">
              <i class="bi bi-people-fill"></i><span>Organisasi Mahasiswa</span>
            </a>
          </li>
          @endif

          @if($isAdmin || $isPenulis)
          <!-- 7. Informasi (Berita & Pengumuman) -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('news.*') || Route::is('pengumuman-agenda.*') || Route::is('faq.*') || Route::is('partner.*') || Route::is('kampus-berdampak.*') || Route::is('akademik.kalender') || Route::is('akreditasi.*') ? '' : 'collapsed' }}" data-bs-target="#informasi-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-newspaper"></i><span>Informasi</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="informasi-nav" class="nav-content collapse {{ Route::is('news.*') || Route::is('pengumuman-agenda.*') || Route::is('faq.*') || Route::is('partner.*') || Route::is('kampus-berdampak.*') || Route::is('akademik.kalender') || Route::is('akreditasi.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('news.index') }}" class="{{ Route::is('news.index') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Semua Berita & Pengumuman</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('news.create') }}" class="{{ Route::is('news.create') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Tulis Berita / Pengumuman</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('pengumuman-agenda.index') }}" class="{{ Route::is('pengumuman-agenda.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Pengumuman & Agenda</span>
                      </a>
                  </li>
                  @if($isAdmin)
                  <li>
                      <a href="{{ route('faq.index') }}" class="{{ Route::is('faq.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>FAQ Informasi</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('partner.index') }}" class="{{ Route::is('partner.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Mitra Kerjasama</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('kampus-berdampak.index') }}" class="{{ Route::is('kampus-berdampak.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Kampus Berdampak</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('akademik.kalender') }}" class="{{ Route::is('akademik.kalender') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Kalender Akademik</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('akreditasi.index') }}" class="{{ Route::is('akreditasi.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Akreditasi</span>
                      </a>
                  </li>
                  @endif
              </ul>
          </li>
          @endif

          @if($isAdmin)
          <!-- PMB (Penerimaan Mahasiswa Baru) - Di Bawah Menu Informasi -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('admin.pmb.*') || Route::is('beasiswa.admin*') ? '' : 'collapsed' }}" data-bs-target="#pmb-admin-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-mortarboard-fill"></i><span>PMB</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="pmb-admin-nav" class="nav-content collapse {{ Route::is('admin.pmb.*') || Route::is('beasiswa.admin*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('admin.pmb.index') }}" class="{{ Route::is('admin.pmb.index') || Route::is('admin.pmb.gelombang') || Route::is('admin.pmb.syarat') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Informasi PMB (Terpadu)</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('admin.pmb.brosur') }}" class="{{ Route::is('admin.pmb.brosur') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Brosur & Poster PMB</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('admin.pmb.dokumen') }}" class="{{ Route::is('admin.pmb.dokumen') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Dokumen Panduan (PDF)</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('admin.pmb.link-daftar') }}" class="{{ Route::is('admin.pmb.link-daftar') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Daftar Online (Link PMB)</span>
                      </a>
                  </li>
              </ul>
          </li>

          <!-- 8. Laboratorium & Fasilitas -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('sarana.*') ? '' : 'collapsed' }}" data-bs-target="#fasilitas-lab-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-cpu"></i><span>Laboratorium & Fasilitas</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="fasilitas-lab-nav" class="nav-content collapse {{ Route::is('sarana.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('sarana.index') }}" class="{{ Route::is('sarana.index') && !request('kategori') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Semua Lab & Fasilitas</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('sarana.index', ['kategori' => 'Laboratorium & Studio']) }}" class="{{ Route::is('sarana.index') && request('kategori') === 'Laboratorium & Studio' ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Data Laboratorium</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('sarana.index', ['kategori' => 'Fasilitas Kampus']) }}" class="{{ Route::is('sarana.index') && request('kategori') === 'Fasilitas Kampus' ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Data Fasilitas Kampus</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('sarana.create') }}" class="{{ Route::is('sarana.create') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Tambah Lab / Fasilitas</span>
                      </a>
                  </li>
              </ul>
          </li>
          @endif

          @if($isAdmin)
          <li class="nav-heading">Layanan Humas</li>
          <li class="nav-item">
              <a class="nav-link {{ Route::is('hero-humas.*') || (Route::is('social-media.*') && request('kategori') === 'humas') || Route::is('pusat-informasi.*') || Route::is('emagazine-humas.*') ? '' : 'collapsed' }}" data-bs-target="#humas-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-newspaper"></i><span>Beranda Humas</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="humas-nav" class="nav-content collapse {{ Route::is('hero-humas.*') || (Route::is('social-media.*') && request('kategori') === 'humas') || Route::is('pusat-informasi.*') || Route::is('emagazine-humas.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('hero-humas.index') }}" class="{{ Route::is('hero-humas.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Hero Humas</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('social-media.index', ['kategori' => 'humas']) }}" class="{{ Route::is('social-media.*') && request('kategori') === 'humas' ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Media Sosial Humas</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('pusat-informasi.index') }}" class="{{ Route::is('pusat-informasi.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Hubungi Kami & Pusat Informasi</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('emagazine-humas.index') }}" class="{{ Route::is('emagazine-humas.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>E-Magazine & Buku Saku</span>
                      </a>
                  </li>
              </ul>
          </li>

          <!-- Layanan Humas (Dropdown Layanan Sesuai Floating Bar & Tombol Humas) -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('unduhan.*') || Route::is('desain-grafis.*') || (Route::is('gallery.*') && request('kategori') === 'humas') || Route::is('layanan-humas.*') || Route::is('template-dokumen.*') || Route::is('informasi-pmb-humas.*') ? '' : 'collapsed' }}" data-bs-target="#layanan-humas-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-grid-fill"></i><span>Layanan Humas</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="layanan-humas-nav" class="nav-content collapse {{ Route::is('unduhan.*') || Route::is('desain-grafis.*') || (Route::is('gallery.*') && request('kategori') === 'humas') || Route::is('layanan-humas.*') || Route::is('template-dokumen.*') || Route::is('informasi-pmb-humas.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('unduhan.index') }}" class="{{ Route::is('unduhan.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Unduhan</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('desain-grafis.index') }}" class="{{ Route::is('desain-grafis.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Desain Grafis</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('template-dokumen.index') }}" class="{{ Route::is('template-dokumen.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Template Dokumen</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('layanan-humas.edit-item', 'panduan-desain') }}" class="{{ request()->route('kode') === 'panduan-desain' ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Panduan Desain & Video</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('gallery.index', ['kategori' => 'humas']) }}" class="{{ Route::is('gallery.*') && request('kategori') === 'humas' ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Galeri Kegiatan</span>
                      </a>
                  </li>
                  <li>
                      <div class="d-flex align-items-center justify-content-between pe-3">
                          <a href="{{ route('layanan-humas.edit-item', 'sihumas') }}" class="{{ request()->route('kode') === 'sihumas' ? 'active' : '' }} flex-grow-1">
                              <i class="bi bi-circle"></i><span>SIHUMAS</span>
                          </a>
                          <a href="https://sihumas.uisbatam.com/" target="_blank" rel="noopener noreferrer" title="Buka Portal SIHUMAS di Tab Baru" class="text-success small ms-1" style="font-size: 11px; opacity: 0.85;">
                              <i class="bi bi-box-arrow-up-right"></i>
                          </a>
                      </div>
                  </li>
                  <li>
                      <a href="{{ route('layanan-humas.edit-item', 'survey-layanan') }}" class="{{ request()->route('kode') === 'survey-layanan' ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Survey Layanan</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('informasi-pmb-humas.index') }}" class="{{ Route::is('informasi-pmb-humas.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Informasi Khusus PMB</span>
                      </a>
                  </li>
              </ul>
          </li>

          <!-- 8. Kontak (Sesuai Urutan Header) -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('contact.*') ? '' : 'collapsed' }}" href="{{ route('contact.index') }}">
                  <i class="bi bi-telephone"></i>
                  <span>Kontak</span>
              </a>
          </li>
          @endif

          <li class="nav-heading">Pengaturan & Administrator</li>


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
                  <span>Warna Frontend & Admin</span>
              </a>
          </li>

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
              <a class="nav-link {{ Route::is('wa-admin.*') ? '' : 'collapsed' }}" href="{{ route('wa-admin.index') }}">
                  <i class="bi bi-whatsapp"></i>
                  <span>Pengaturan WA Admin</span>
              </a>
          </li>

          <li class="nav-item">
              <a class="nav-link {{ Route::is('backup.*') ? '' : 'collapsed' }}" href="{{ route('backup.index') }}">
                  <i class="bi bi-database-check"></i>
                  <span>Backup Database & Storage</span>
              </a>
          </li>
          @endif

      </ul>

  </aside>
