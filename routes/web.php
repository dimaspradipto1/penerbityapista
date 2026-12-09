<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AkademikController;
use App\Http\Controllers\AkreditasiController;
use App\Http\Controllers\AlurPenerbitanController;
use App\Http\Controllers\AdminPmbController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\BahasaSettingController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\BeasiswaSettingController;
use App\Http\Controllers\BookCategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookStoreController;
use App\Http\Controllers\PaketPenerbitanController;
use App\Http\Controllers\StoreSettingController;
use App\Http\Controllers\BreadcrumbController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DesainGrafisController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\EmagazineHumasController;
use App\Http\Controllers\FacultyStatController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HeroHumasController;
use App\Http\Controllers\IkapiSettingController;
use App\Http\Controllers\InformasiPmbHumasController;
use App\Http\Controllers\KampusBerdampakController;
use App\Http\Controllers\KurikulumController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\LayananHumasController;
use App\Http\Controllers\LayananTerkaitController;
use App\Http\Controllers\MilestoneController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NilaiPerusahaanController;
use App\Http\Controllers\OrderAdminController;
use App\Http\Controllers\OrganisasiMahasiswaController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\PartnerAgreementController;
use App\Http\Controllers\PengumumanAgendaController;
use App\Http\Controllers\PmbSettingController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProgramStudiController;
use App\Http\Controllers\PublikasiController;
use App\Http\Controllers\PusatInformasiHumasController;
use App\Http\Controllers\SambutanDekanController;
use App\Http\Controllers\SaranaController;
use App\Http\Controllers\SocialMediaController;
use App\Http\Controllers\StrukturOrganisasiController;
use App\Http\Controllers\TemplateDokumenController;
use App\Http\Controllers\TenagaPendidikController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\TopbarController;
use App\Http\Controllers\TriDharmaController;
use App\Http\Controllers\UnduhanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VisiMisiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Frontend / Public Routes — FIKES (Fakultas Ilmu Kesehatan)
|--------------------------------------------------------------------------
*/
Route::controller(FrontendController::class)->group(function () {
    Route::get('/', 'homepage')->name('homepage');
    Route::get('/realtime-state', 'realtimeState')->name('homepage.realtime-state');
    Route::get('/tentang', 'tentang')->name('homepage.tentang');
    Route::get('/sambutan-rektor', 'sambutanDekan')->name('homepage.sambutan-rektor');
    Route::get('/sambutan-dekan', fn () => redirect()->route('homepage.sambutan-rektor', [], 301))->name('homepage.sambutan-dekan');
    Route::get('/visi-misi', 'visiMisi')->name('homepage.visi-misi');
    Route::get('/sejarah', 'sejarah')->name('homepage.sejarah');
    Route::get('/organisasi', 'strukturOrganisasi')->name('homepage.struktur-organisasi');
    Route::get('/organisasi/{slug}', 'pimpinanDetail')->name('homepage.pimpinan.detail');
    Route::get('/profil-pimpinan', 'strukturOrganisasi')->name('homepage.profil-pimpinan');
    Route::get('/profil-pimpinan/{slug}', 'pimpinanDetail');
    Route::get('/kurikulum', 'kurikulum')->name('homepage.kurikulum');
    Route::get('/kalender-akademik', 'kalenderAkademik')->name('homepage.kalender-akademik');
    Route::get('/pedoman-akademik', 'pedomanAkademik')->name('homepage.pedoman-akademik');
    Route::get('/sistem-akademik', 'sistemAkademik')->name('homepage.sistem-akademik');
    Route::get('/akreditasi', 'akreditasi')->name('homepage.akreditasi');
    Route::get('/program-studi', 'programStudi')->name('homepage.program-studi');
    Route::get('/fakultas', 'programStudi')->name('homepage.fakultas');
    Route::get('/program-studi/{slug}', 'programStudiDetail')->name('homepage.program-studi.detail');
    Route::get('/kampus-berdampak', 'kampusBerdampak')->name('homepage.kampus-berdampak');
    Route::get('/kerjasama', 'kerjasama')->name('homepage.kerjasama');
    Route::get('/layanan', 'programStudi')->name('homepage.layanan');
    Route::get('/layanan/{slug}', 'programStudiDetail')->name('homepage.layanan.detail');
    Route::get('/fasilitas', 'fasilitas')->name('homepage.fasilitas');
    Route::get('/fasilitas/{slug}', 'fasilitasDetail')->name('homepage.fasilitas.detail');
    Route::get('/galeri', 'galeri')->name('homepage.galeri');
    Route::get('/galeri/humas', 'galeriHumas')->name('homepage.galeri.humas');
    Route::get('/galeri/universitas', 'galeriUniversitas')->name('homepage.galeri.universitas');
    Route::get('/galeri/{slug}', 'galeriDetail')->name('homepage.galeri.detail');
    Route::get('/prestasi-mahasiswa', 'prestasi')->name('homepage.prestasi');
    Route::get('/prestasi-mahasiswa/{slug}', 'prestasiDetail')->name('homepage.prestasi.detail');
    Route::get('/organisasi-mahasiswa', 'organisasiMahasiswa')->name('homepage.organisasi');
    Route::get('/organisasi-mahasiswa/{slug}', 'organisasiMahasiswaDetail')->name('homepage.organisasi.detail');
    Route::redirect('/dosen', '/layanan')->name('homepage.dosen');
    Route::get('/testimoni', 'testimoni')->name('homepage.testimoni');
    Route::get('/alumni', 'testimoni')->name('homepage.alumni');
    Route::get('/alumni/kirim-testimoni', 'alumniCreateTestimoni')->name('homepage.alumni.create');
    Route::get('/alumni/captcha-refresh', 'refreshAlumniCaptcha')->name('homepage.alumni.captcha-refresh');
    Route::post('/alumni/kirim-testimoni', 'storeTestimonial')
        ->name('homepage.alumni.store')
        ->middleware('throttle:3,10');
    Route::get('/berita', 'news')->name('homepage.news');
    Route::get('/berita/kategori/{categorySlug}', 'newsCategory')->name('homepage.news.category');
    Route::get('/berita/{slug}', 'newsDetail')->name('homepage.news.detail');
    Route::get('/pengumuman-agenda', 'pengumumanAgenda')->name('homepage.pengumuman-agenda');
    Route::get('/pengumuman-agenda/{slug}', 'pengumumanAgendaDetail')->name('homepage.pengumuman-agenda.detail');
    Route::get('/beasiswa', 'beasiswa')->name('homepage.beasiswa');
    Route::get('/keunggulan/{feature}', 'featureDetail')->name('homepage.feature.detail');
    Route::get('/faq', 'faq')->name('homepage.faq');
    Route::get('/humas', 'humas')->name('homepage.humas');
    Route::get('/unduhan', 'unduhan')->name('homepage.unduhan');
    Route::get('/unduhan/{kategori}', 'unduhan')->name('homepage.unduhan.kategori');
    Route::get('/desain-grafis', 'desainGrafis')->name('homepage.desain-grafis');
    Route::get('/template-dokumen', 'templateDokumen')->name('homepage.template-dokumen');
    Route::get('/sihumas', fn () => redirect()->away('https://sihumas.uisbatam.com/'))->name('homepage.sihumas');
    Route::get('/permintaan-rilis', fn () => redirect()->away('https://sihumas.uisbatam.com/'))->name('homepage.permintaan-rilis');
    Route::get('/pendampingan-acara', fn () => redirect()->away('https://sihumas.uisbatam.com/'))->name('homepage.pendampingan-acara');
    Route::get('/survey-layanan', 'surveyLayanan')->name('homepage.survey-layanan');
    Route::get('/informasi-khusus-pmb', 'informasiKhususPmb')->name('homepage.informasi-pmb');
    Route::get('/brosur-pmb', 'pmbBrosur')->name('homepage.pmb-brosur');
    Route::get('/brosur-pmb/download/{id}', 'downloadBrosur')->name('homepage.pmb-brosur.download');
    Route::get('/brosur-pmb/download-pdf/{id}', 'downloadBrosurPdf')->name('homepage.pmb-brosur.download-pdf');
    Route::get('/panduan-pmb', 'pmbPanduan')->name('homepage.pmb-panduan');
    Route::get('/kontak', 'kontak')->name('homepage.kontak');
});

/*
|--------------------------------------------------------------------------
| Frontend Katalog Buku & E-Commerce (Penerbit Yapista Ibnu Sina)
|--------------------------------------------------------------------------
*/
Route::controller(BookStoreController::class)->group(function () {
    Route::get('/katalog', 'katalog')->name('homepage.katalog');
    Route::get('/buku/{slug}', 'detail')->name('homepage.buku.detail');
    Route::get('/keranjang', 'cart')->name('homepage.cart');
    Route::post('/keranjang/tambah', 'addToCart')->name('homepage.cart.add');
    Route::post('/keranjang/update', 'updateCart')->name('homepage.cart.update');
    Route::get('/checkout', 'checkout')->name('homepage.checkout');
    Route::post('/checkout', 'placeOrder')->name('homepage.checkout.store');
    Route::get('/cek-pesanan', 'trackOrder')->name('homepage.pesanan.track');
    Route::get('/pesanan/{orderCode}', 'orderSummary')->name('homepage.pesanan.show');
    Route::get('/pesanan/{orderCode}/invoice', 'publicInvoice')->name('homepage.pesanan.invoice');
    Route::post('/pesanan/{orderCode}/bukti', 'uploadProof')->name('homepage.pesanan.proof');
    Route::get('/pesanan/{orderCode}/ebook/{item}', 'downloadEbook')->name('homepage.pesanan.ebook');
});

Route::get('/paket-penerbitan', [FrontendController::class, 'paketPenerbitan'])->name('homepage.paket-penerbitan');

// Dedicated media route untuk cover buku, preview PDF, dan bukti transfer (aman di cPanel tanpa perlu symlink public/storage)
Route::get('/media-buku/{path}', function (string $path) {
    $cleanPath = ltrim(urldecode($path), '/');
    if (str_contains($cleanPath, '..')) {
        abort(403);
    }
    if (\Illuminate\Support\Facades\Storage::disk('public')->exists($cleanPath)) {
        return \Illuminate\Support\Facades\Storage::disk('public')->response($cleanPath);
    }
    $publicFull = public_path($cleanPath);
    if (file_exists($publicFull) && is_file($publicFull)) {
        return response()->file($publicFull);
    }
    abort(404);
})->where('path', '.*')->name('book.media');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'login')->name('login');
    Route::post('/loginproses', 'loginproses')->name('loginproses');
    Route::get('/logout', 'logout')->name('logout');
});

/*
|--------------------------------------------------------------------------
| Dashboard / Admin Routes (Auth Protected)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'checkrole'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Katalog Buku, Kategori & Manajemen Pesanan (E-Commerce Penerbit)
    Route::resource('admin-kategori-buku', BookCategoryController::class)
        ->parameters(['admin-kategori-buku' => 'bookCategory'])
        ->names('book-category')
        ->only(['index', 'store', 'update', 'destroy']);
    Route::resource('admin-buku', BookController::class)
        ->parameters(['admin-buku' => 'book'])
        ->names('books')
        ->except(['show']);
    Route::get('admin-pesanan', [OrderAdminController::class, 'index'])->name('orders.index');
    Route::get('admin-pesanan/{order}', [OrderAdminController::class, 'show'])->name('orders.show');
    Route::put('admin-pesanan/{order}', [OrderAdminController::class, 'update'])->name('orders.update');
    Route::get('admin-pesanan/{order}/invoice', [OrderAdminController::class, 'invoice'])->name('orders.invoice');
    Route::delete('admin-pesanan/{order}', [OrderAdminController::class, 'destroy'])->name('orders.destroy');
    Route::get('admin-pengaturan-toko', [StoreSettingController::class, 'index'])->name('store-setting.index');
    Route::post('admin-pengaturan-toko', [StoreSettingController::class, 'update'])->name('store-setting.update');
    Route::post('admin-pengaturan-toko/test-wa', [StoreSettingController::class, 'testWa'])->name('store-setting.test-wa');
    Route::get('admin-paket-penerbitan', [PaketPenerbitanController::class, 'index'])->name('paket-penerbitan.index');
    Route::post('admin-paket-penerbitan', [PaketPenerbitanController::class, 'store'])->name('paket-penerbitan.store');
    Route::post('admin-paket-penerbitan/{paketPenerbitan}/update', [PaketPenerbitanController::class, 'update'])->name('paket-penerbitan.post-update');
    Route::delete('admin-paket-penerbitan/{paketPenerbitan}', [PaketPenerbitanController::class, 'destroy'])->name('paket-penerbitan.destroy');
    Route::resource('admin-alur-penerbitan', AlurPenerbitanController::class)
        ->parameters(['admin-alur-penerbitan' => 'alurPenerbitan'])
        ->names('alur-penerbitan')
        ->only(['index', 'store', 'update', 'destroy']);
    Route::get('admin-ikapi', [IkapiSettingController::class, 'index'])->name('ikapi-setting.index');
    Route::post('admin-ikapi', [IkapiSettingController::class, 'update'])->name('ikapi-setting.update');

    // My Profile & Self Password Management
    Route::get('/my-profile', [UserController::class, 'myProfile'])->name('user.my-profile');
    Route::patch('/my-profile', [UserController::class, 'updateMyProfile'])->name('user.update-my-profile');
    Route::patch('/my-profile/password', [UserController::class, 'updateMyPassword'])->name('user.update-my-password');

    Route::get('/user/{user}/update-password', [UserController::class, 'updatePasswordForm'])
        ->name('user.updatePasswordForm');
    Route::patch('/user/{user}/update-password', [UserController::class, 'updatePassword'])
        ->name('user.updatePassword');

    Route::resource('user', UserController::class);
    Route::resource('gallery', GalleryController::class);
    Route::resource('profil', ProfilController::class);
    Route::resource('contact', ContactController::class);
    Route::post('news/upload-image', [NewsController::class, 'uploadImage'])->name('news.upload-image');
    Route::get('news/download-template', [NewsController::class, 'downloadTemplate'])->name('news.download-template');
    Route::get('news/export-excel', [NewsController::class, 'exportExcel'])->name('news.export-excel');
    Route::post('news/import-excel', [NewsController::class, 'importExcel'])->name('news.import-excel');
    Route::resource('news', NewsController::class);
    Route::resource('admin-pengumuman-agenda', PengumumanAgendaController::class)
        ->parameters(['admin-pengumuman-agenda' => 'pengumumanAgenda'])
        ->names('pengumuman-agenda')
        ->except(['show']);
    Route::resource('admin-faq', FaqController::class)
        ->parameters(['admin-faq' => 'faq'])
        ->names('faq');
    Route::resource('about', AboutController::class);
    Route::get('sambutan-rektor-admin', [SambutanDekanController::class, 'index'])->name('sambutan-rektor.index');
    Route::put('sambutan-rektor-admin', [SambutanDekanController::class, 'update'])->name('sambutan-rektor.update');
    Route::get('sambutan-dekan-admin', [SambutanDekanController::class, 'index'])->name('sambutan-dekan.index');
    Route::put('sambutan-dekan-admin', [SambutanDekanController::class, 'update'])->name('sambutan-dekan.update');
    Route::get('pmb-setting-admin', [PmbSettingController::class, 'index'])->name('pmb-setting.index');
    Route::put('pmb-setting-admin', [PmbSettingController::class, 'update'])->name('pmb-setting.update');
    Route::get('admin-program-beasiswa', [BeasiswaSettingController::class, 'index'])->name('beasiswa.admin');
    Route::put('admin-program-beasiswa', [BeasiswaSettingController::class, 'update'])->name('beasiswa.admin.update');
    Route::get('admin-hero-humas', [HeroHumasController::class, 'index'])->name('hero-humas.index');
    Route::put('admin-hero-humas', [HeroHumasController::class, 'update'])->name('hero-humas.update');
    Route::resource('admin-unduhan', UnduhanController::class)
        ->parameters(['admin-unduhan' => 'unduhan'])
        ->names('unduhan');
    Route::put('admin-desain-grafis-setting', [DesainGrafisController::class, 'updateSetting'])->name('desain-grafis.update-setting');
    Route::resource('admin-desain-grafis', DesainGrafisController::class)
        ->parameters(['admin-desain-grafis' => 'desainGrafis'])
        ->names('desain-grafis');
    Route::put('admin-pusat-informasi/setting', [PusatInformasiHumasController::class, 'updateSetting'])->name('pusat-informasi.update-setting');
    Route::resource('admin-pusat-informasi', PusatInformasiHumasController::class)
        ->parameters(['admin-pusat-informasi' => 'pusatInformasi'])
        ->names('pusat-informasi');
    Route::get('admin-emagazine-humas', [EmagazineHumasController::class, 'index'])->name('emagazine-humas.index');
    Route::put('admin-emagazine-humas', [EmagazineHumasController::class, 'update'])->name('emagazine-humas.update');
    Route::get('admin-layanan-humas', [LayananHumasController::class, 'index'])->name('layanan-humas.index');
    Route::get('admin-layanan-humas/{kode}', [LayananHumasController::class, 'editItem'])->name('layanan-humas.edit-item');
    Route::put('admin-layanan-humas/{kode}', [LayananHumasController::class, 'updateItem'])->name('layanan-humas.update-item');
    Route::get('admin-informasi-pmb-humas', [InformasiPmbHumasController::class, 'index'])->name('informasi-pmb-humas.index');
    Route::put('admin-informasi-pmb-humas', [InformasiPmbHumasController::class, 'update'])->name('informasi-pmb-humas.update');
    Route::put('admin-template-dokumen/setting', [TemplateDokumenController::class, 'updateSetting'])->name('template-dokumen.update-setting');
    Route::resource('admin-template-dokumen', TemplateDokumenController::class)
        ->parameters(['admin-template-dokumen' => 'templateDokumen'])
        ->names('template-dokumen');

    // Akademik Routes
    Route::prefix('admin-akademik')->name('akademik.')->group(function () {
        Route::get('kurikulum', [AkademikController::class, 'kurikulum'])->name('kurikulum');
        Route::get('kalender', [AkademikController::class, 'kalender'])->name('kalender');
        Route::post('kalender/sync-dokumen', [AkademikController::class, 'syncKalenderFromDokumen'])->name('kalender.sync');
        Route::get('pedoman', [AkademikController::class, 'pedoman'])->name('pedoman');
        Route::get('sistem', [AkademikController::class, 'sistem'])->name('sistem');
        Route::put('{tipe}', [AkademikController::class, 'update'])->name('update');
    });

    // Akreditasi Routes
    Route::resource('admin-akreditasi', AkreditasiController::class)
        ->parameters(['admin-akreditasi' => 'akreditasi'])
        ->names('akreditasi');

    // Modul PMB Admin Routes
    Route::prefix('admin-pmb')->name('admin.pmb.')->controller(AdminPmbController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::put('/informasi', 'updateInformasi')->name('informasi.update');
        Route::get('/gelombang', 'gelombang')->name('gelombang');
        Route::put('/gelombang', 'updateGelombang')->name('gelombang.update');
        Route::get('/syarat', 'syarat')->name('syarat');
        Route::put('/syarat', 'updateSyarat')->name('syarat.update');
        Route::get('/brosur', 'brosur')->name('brosur');
        Route::post('/brosur', 'storeBrosur')->name('brosur.store');
        Route::put('/brosur/{brosur}', 'updateBrosurItem')->name('brosur.update-item');
        Route::delete('/brosur/{brosur}', 'destroyBrosur')->name('brosur.destroy');
        Route::get('/dokumen', 'dokumen')->name('dokumen');
        Route::put('/dokumen', 'updateDokumen')->name('dokumen.update');
        Route::get('/link-daftar', 'linkDaftar')->name('link-daftar');
        Route::put('/link-daftar', 'updateLinkDaftar')->name('link-daftar.update');
    });

    Route::post('milestone/setting', [MilestoneController::class, 'updateSetting'])->name('milestone.update-setting');
    Route::resource('milestone', MilestoneController::class);
    Route::resource('admin-kurikulum', KurikulumController::class)
        ->parameters(['admin-kurikulum' => 'kurikulum'])
        ->names('kurikulum');
    Route::post('admin-banner-tambah', [BannerController::class, 'store'])->name('banner.post-store');
    Route::post('admin-banner-simpan/{banner}', [BannerController::class, 'update'])->name('banner.post-update');
    Route::resource('banner', BannerController::class);
    Route::post('admin-buku-terbaru-simpan/{layananTerkait}', [LayananTerkaitController::class, 'update'])->name('layanan-terkait.post-update');
    Route::post('layanan-terkait/setting', [LayananTerkaitController::class, 'updateSetting'])->name('layanan-terkait.update-setting');
    Route::resource('layanan-terkait', LayananTerkaitController::class);
    Route::post('social-media/setting', [SocialMediaController::class, 'updateSetting'])->name('social-media.update-setting');
    Route::resource('social-media', SocialMediaController::class)
        ->parameters(['social-media' => 'socialMedia']);
    Route::resource('feature', FeatureController::class);
    Route::resource('sarana', SaranaController::class);
    Route::resource('tridharma', TriDharmaController::class);
    Route::resource('tenaga-pendidik', TenagaPendidikController::class);
    Route::resource('testimonial', TestimonialController::class);
    Route::resource('prestasi', PrestasiController::class);
    Route::post('admin-organisasi-mahasiswa/setting', [OrganisasiMahasiswaController::class, 'updateSetting'])->name('organisasi-mahasiswa.update-setting');
    Route::resource('admin-organisasi-mahasiswa', OrganisasiMahasiswaController::class)
        ->parameters(['admin-organisasi-mahasiswa' => 'organisasi-mahasiswa'])
        ->names('organisasi-mahasiswa');
    Route::get('admin-program-studi', [LayananController::class, 'index'])->name('layanan.index');
    Route::post('admin-program-studi', [LayananController::class, 'updateAll'])->name('layanan.update-all');
    Route::resource('admin-kelola-prodi', ProgramStudiController::class)
        ->parameters(['admin-kelola-prodi' => 'programStudi'])
        ->names('program-studi')
        ->except(['show']);
    Route::get('admin-publikasi', [PublikasiController::class, 'index'])->name('publikasi.index');
    Route::post('admin-publikasi', [PublikasiController::class, 'updateAll'])->name('publikasi.update-all');

    // Dosen Bulk Actions & Excel Import / Template
    Route::post('admin-dosen/bulk-delete', [DosenController::class, 'bulkDelete'])->name('dosen.bulk-delete');
    Route::post('admin-dosen/delete-all', [DosenController::class, 'deleteAll'])->name('dosen.delete-all');
    Route::get('admin-dosen/download-template', [DosenController::class, 'downloadTemplate'])->name('dosen.download-template');
    Route::post('admin-dosen/import-excel', [DosenController::class, 'importExcel'])->name('dosen.import-excel');
    Route::resource('admin-dosen', DosenController::class)
        ->parameters(['admin-dosen' => 'dosen'])
        ->names('dosen');
    Route::resource('admin-topbar', TopbarController::class)
        ->parameters(['admin-topbar' => 'topbar'])
        ->names('topbar');
    Route::post('struktur-organisasi/bagan', [StrukturOrganisasiController::class, 'storeBagan'])->name('struktur-organisasi.bagan.store');
    Route::delete('struktur-organisasi/bagan/{id}', [StrukturOrganisasiController::class, 'destroyBagan'])->name('struktur-organisasi.bagan.destroy');
    Route::post('struktur-organisasi/manajemen', [StrukturOrganisasiController::class, 'storeManajemen'])->name('struktur-organisasi.manajemen.store');
    Route::put('struktur-organisasi/manajemen/{manajemen}', [StrukturOrganisasiController::class, 'updateManajemen'])->name('struktur-organisasi.manajemen.update');
    Route::delete('struktur-organisasi/manajemen/{manajemen}', [StrukturOrganisasiController::class, 'destroyManajemen'])->name('struktur-organisasi.manajemen.destroy');
    Route::resource('struktur-organisasi', StrukturOrganisasiController::class);
    Route::post('admin-mitra-simpan/{partner}', [PartnerController::class, 'update'])->name('partner.post-update');
    Route::resource('partner', PartnerController::class);
    Route::get('partner/{partner}/agreements', [PartnerAgreementController::class, 'index'])->name('partner.agreements.index');
    Route::get('partner/{partner}/agreements/create', [PartnerAgreementController::class, 'create'])->name('partner.agreements.create');
    Route::post('partner/{partner}/agreements', [PartnerAgreementController::class, 'store'])->name('partner.agreements.store');
    Route::get('partner/{partner}/agreements/{agreement}/edit', [PartnerAgreementController::class, 'edit'])->name('partner.agreements.edit');
    Route::put('partner/{partner}/agreements/{agreement}', [PartnerAgreementController::class, 'update'])->name('partner.agreements.update');
    Route::delete('partner/{partner}/agreements/{agreement}', [PartnerAgreementController::class, 'destroy'])->name('partner.agreements.destroy');

    // Kampus Berdampak
    Route::prefix('admin-kampus-berdampak')->name('kampus-berdampak.')->group(function () {
        Route::get('/', [KampusBerdampakController::class, 'index'])->name('index');
        Route::put('/setting', [KampusBerdampakController::class, 'updateSetting'])->name('setting.update');
        Route::post('/program', [KampusBerdampakController::class, 'storeProgram'])->name('program.store');
        Route::put('/program/{program}', [KampusBerdampakController::class, 'updateProgram'])->name('program.update');
        Route::delete('/program/{program}', [KampusBerdampakController::class, 'destroyProgram'])->name('program.destroy');
    });
    Route::put('visimisi-header', [VisiMisiController::class, 'updateHeader'])->name('visimisi.update-header');
    Route::match(['post', 'put'], 'visimisi-konten', [VisiMisiController::class, 'updateContent'])->name('visimisi.update-content');
    Route::match(['post', 'put'], 'visimisi/update-content', [VisiMisiController::class, 'updateContent']);
    Route::post('visimisi-background', [VisiMisiController::class, 'updateBackground'])->name('visimisi.update-background');
    Route::post('visimisi/update-background', [VisiMisiController::class, 'updateBackground']);
    Route::delete('visimisi-delete-background', [VisiMisiController::class, 'deleteBackground'])->name('visimisi.delete-background');
    Route::delete('visimisi/delete-background', [VisiMisiController::class, 'deleteBackground']);
    Route::resource('visimisi', VisiMisiController::class);
    Route::resource('nilaiperusahaan', NilaiPerusahaanController::class);
    Route::resource('faculty-stat', FacultyStatController::class);

    // Pengaturan Bahasa (Multi-Language)
    Route::get('admin-bahasa', [BahasaSettingController::class, 'index'])->name('bahasa.index');
    Route::post('admin-bahasa', [BahasaSettingController::class, 'store'])->name('bahasa.store');
    Route::post('admin-bahasa/update-all', [BahasaSettingController::class, 'updateAll'])->name('bahasa.update-all');
    Route::put('admin-bahasa/{id}', [BahasaSettingController::class, 'update'])->name('bahasa.update');
    Route::post('admin-bahasa/{id}/toggle', [BahasaSettingController::class, 'toggle'])->name('bahasa.toggle');
    Route::post('admin-bahasa/{id}/set-default', [BahasaSettingController::class, 'setDefault'])->name('bahasa.set-default');
    Route::delete('admin-bahasa/{id}', [BahasaSettingController::class, 'destroy'])->name('bahasa.destroy');

    // Pengaturan Warna Frontend, Admin & Tata Letak Beranda (Sistem Theme Setting Modern Seperti FIKES)
    Route::get('admin-theme', [\App\Http\Controllers\ThemeSettingController::class, 'index'])->name('theme.index');
    Route::post('admin-theme', [\App\Http\Controllers\ThemeSettingController::class, 'update'])->name('theme.update');
    Route::post('admin-theme/layout', [\App\Http\Controllers\ThemeSettingController::class, 'updateLayout'])->name('theme.update-layout');
    Route::post('admin-theme/reset-layout', [\App\Http\Controllers\ThemeSettingController::class, 'resetLayout'])->name('theme.reset-layout');
    Route::post('admin-theme/reset', [\App\Http\Controllers\ThemeSettingController::class, 'reset'])->name('theme.reset');

    // Warna Header, Footer & Tata Letak Beranda (Legacy Tampilan)
    Route::get('admin-tampilan', [\App\Http\Controllers\TampilanController::class, 'index'])->name('tampilan.index');
    Route::put('admin-tampilan/header', [\App\Http\Controllers\TampilanController::class, 'updateHeader'])->name('tampilan.update-header');
    Route::put('admin-tampilan/footer', [\App\Http\Controllers\TampilanController::class, 'updateFooter'])->name('tampilan.update-footer');
    Route::put('admin-tampilan/layout', [\App\Http\Controllers\TampilanController::class, 'updateLayout'])->name('tampilan.update-layout');
    Route::post('admin-tampilan/reset/{group}', [\App\Http\Controllers\TampilanController::class, 'reset'])
        ->whereIn('group', ['header', 'footer', 'layout'])
        ->name('tampilan.reset');

    // Pengaturan Breadcrumb & Hero Banner Halaman Frontend
    Route::get('admin-breadcrumb', [BreadcrumbController::class, 'index'])->name('breadcrumb-setting.index');
    Route::post('admin-breadcrumb/reset-all', [BreadcrumbController::class, 'resetAll'])->name('breadcrumb-setting.reset-all');
    Route::get('admin-breadcrumb/{breadcrumb}/edit', [BreadcrumbController::class, 'edit'])->name('breadcrumb-setting.edit');
    Route::put('admin-breadcrumb/{breadcrumb}', [BreadcrumbController::class, 'update'])->name('breadcrumb-setting.update');
    Route::post('admin-breadcrumb/{breadcrumb}/reset', [BreadcrumbController::class, 'reset'])->name('breadcrumb-setting.reset');

    // Pengaturan WA Admin
    Route::get('admin-wa-setting', [\App\Http\Controllers\WaAdminController::class, 'index'])->name('wa-admin.index');
    Route::put('admin-wa-setting', [\App\Http\Controllers\WaAdminController::class, 'update'])->name('wa-admin.update');

    // Login page and navbar settings
    Route::get('admin-pengaturan-login', [\App\Http\Controllers\AdminSettingsController::class, 'login'])->name('auth-settings.index');
    Route::put('admin-pengaturan-login', [\App\Http\Controllers\AdminSettingsController::class, 'updateLogin'])->name('auth-settings.update');
    Route::post('admin-pengaturan-login/reset', [\App\Http\Controllers\AdminSettingsController::class, 'resetLogin'])->name('auth-settings.reset');
    Route::get('admin-pengaturan-navbar', [\App\Http\Controllers\AdminSettingsController::class, 'navbar'])->name('navbar-settings.index');
    Route::put('admin-pengaturan-navbar', [\App\Http\Controllers\AdminSettingsController::class, 'updateNavbar'])->name('navbar-settings.update');

    // Backup Database & Storage
    Route::prefix('admin-backup')->name('backup.')->group(function () {
        Route::get('/', [BackupController::class, 'index'])->name('index');
        Route::get('/export-database', [BackupController::class, 'exportDatabase'])->name('export-database');
        Route::post('/import-database', [BackupController::class, 'importDatabase'])->name('import-database');
        Route::get('/export-storage', [BackupController::class, 'exportStorage'])->name('export-storage');
        Route::post('/import-storage', [BackupController::class, 'importStorage'])->name('import-storage');
    });
});

// Endpoint Live Sync (Auto-Update Frontend & Admin Tanpa Reload)
Route::get('/api/live-state', [\App\Http\Controllers\ThemeSettingController::class, 'liveState'])->name('api.live-state');

// Fallback Serving Storage (Menjamin semua file upload tetap tampil meskipun symlink public/storage belum dibuat di cPanel/shared hosting)
Route::get('/storage/{path}', function (string $path) {
    $cleanPath = ltrim(urldecode($path), '/');
    if (\Illuminate\Support\Facades\Storage::disk('public')->exists($cleanPath)) {
        return \Illuminate\Support\Facades\Storage::disk('public')->response($cleanPath);
    }
    $baseName = basename($cleanPath);
    if (\Illuminate\Support\Facades\Storage::disk('public')->exists('visi-misi/' . $baseName)) {
        return \Illuminate\Support\Facades\Storage::disk('public')->response('visi-misi/' . $baseName);
    }
    abort(404);
})->where('path', '.*')->name('storage.fallback');
