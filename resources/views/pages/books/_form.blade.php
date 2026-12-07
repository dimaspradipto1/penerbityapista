@php $b = $book ?? null; @endphp

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <strong>Periksa kembali isian form:</strong>
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    <!-- Kolom Kiri: Identitas & Metadata Akademik -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body pt-4">
                <h5 class="card-title pt-0 mb-3"><i class="bi bi-book text-success me-1"></i> Identitas & Metadata Buku</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" value="{{ old('judul', $b->judul ?? '') }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Subjudul</label>
                        <input type="text" name="subjudul" class="form-control" value="{{ old('subjudul', $b->subjudul ?? '') }}" placeholder="Opsional">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Penulis <span class="text-danger">*</span></label>
                        <input type="text" name="penulis" class="form-control" value="{{ old('penulis', $b->penulis ?? '') }}" placeholder="Contoh: Dr. Ahmad, M.Si., dkk." required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Afiliasi / Institusi Penulis</label>
                        <input type="text" name="afiliasi_penulis" class="form-control" value="{{ old('afiliasi_penulis', $b->afiliasi_penulis ?? 'Universitas Ibnu Sina Batam') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Editor</label>
                        <input type="text" name="editor" class="form-control" value="{{ old('editor', $b->editor ?? 'Tim Redaksi Penerbit Yapista Ibnu Sina') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ISBN (Cetak)</label>
                        <input type="text" name="isbn" class="form-control" value="{{ old('isbn', $b->isbn ?? '') }}" placeholder="978-623-xxxxx-x-x">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">e-ISBN (Digital)</label>
                        <input type="text" name="e_isbn" class="form-control" value="{{ old('e_isbn', $b->e_isbn ?? '') }}" placeholder="978-623-xxxxx-x-x">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="book_category_id" class="form-select">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('book_category_id', $b->book_category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Jenis Buku <span class="text-danger">*</span></label>
                        <select name="jenis_buku" class="form-select" required>
                            @foreach($jenisOptions as $opt)
                                <option value="{{ $opt }}" {{ old('jenis_buku', $b->jenis_buku ?? 'Buku Referensi') === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Bidang Ilmu</label>
                        <select name="bidang_ilmu" class="form-select">
                            <option value="">-- Pilih Bidang Ilmu --</option>
                            @foreach($bidangOptions as $opt)
                                <option value="{{ $opt }}" {{ old('bidang_ilmu', $b->bidang_ilmu ?? '') === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="form-control" value="{{ old('tahun_terbit', $b->tahun_terbit ?? date('Y')) }}" min="1990" max="2099">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Edisi / Cetakan</label>
                        <input type="text" name="edisi" class="form-control" value="{{ old('edisi', $b->edisi ?? 'Cetakan I') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Jumlah Halaman</label>
                        <input type="text" name="jumlah_halaman" class="form-control" value="{{ old('jumlah_halaman', $b->jumlah_halaman ?? '') }}" placeholder="xii + 220 hlm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Ukuran Buku</label>
                        <input type="text" name="ukuran_buku" class="form-control" value="{{ old('ukuran_buku', $b->ukuran_buku ?? '15.5 x 23 cm (Unesco)') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Bahasa</label>
                        <input type="text" name="bahasa" class="form-control" value="{{ old('bahasa', $b->bahasa ?? 'Indonesia') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Berat Buku (Gram)</label>
                        <input type="number" name="berat_gram" class="form-control" value="{{ old('berat_gram', $b->berat_gram ?? 300) }}" min="0">
                    </div>
                    <div class="col-12">
                        <label for="sinopsis" class="form-label fw-semibold">Sinopsis / Deskripsi Buku</label>
                        <textarea id="sinopsis" name="sinopsis" class="form-control tinymce-editor" rows="6" placeholder="Ringkasan isi buku, sasaran pembaca, dan keunggulan buku...">{{ old('sinopsis', $b->sinopsis ?? '') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label for="daftar_isi" class="form-label fw-semibold">Daftar Isi Ringkas</label>
                        <textarea id="daftar_isi" name="daftar_isi" class="form-control tinymce-editor" rows="6" placeholder="Bab 1: Pendahuluan&#10;Bab 2: Landasan Teori">{{ old('daftar_isi', $b->daftar_isi ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body pt-4">
                <h5 class="card-title pt-0 mb-3"><i class="bi bi-shop text-success me-1"></i> Link Marketplace & Platform Digital (Opsional)</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Link Shopee</label>
                        <input type="url" name="link_shopee" class="form-control" value="{{ old('link_shopee', $b->link_shopee ?? '') }}" placeholder="https://shopee.co.id/...">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Link Tokopedia</label>
                        <input type="url" name="link_tokopedia" class="form-control" value="{{ old('link_tokopedia', $b->link_tokopedia ?? '') }}" placeholder="https://tokopedia.com/...">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Link YP Read / E-Book</label>
                        <input type="url" name="link_ypread" class="form-control" value="{{ old('link_ypread', $b->link_ypread ?? '') }}" placeholder="https://...">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Harga, Stok, Media & Status -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body pt-4">
                <h5 class="card-title pt-0 mb-3"><i class="bi bi-tag text-success me-1"></i> Harga, Format & Stok</h5>

                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="tersedia_cetak" value="1" id="tersediaCetak" {{ old('tersedia_cetak', $b->tersedia_cetak ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="tersediaCetak">Tersedia Buku Cetak</label>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Harga Cetak Normal (Rp)</label>
                    <input type="number" name="harga_cetak" class="form-control" value="{{ old('harga_cetak', $b->harga_cetak ?? 0) }}" min="0">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Harga Promo / Diskon (Rp, opsional)</label>
                    <input type="number" name="harga_diskon_cetak" class="form-control" value="{{ old('harga_diskon_cetak', $b->harga_diskon_cetak ?? '') }}" min="0" placeholder="Kosongkan jika tidak diskon">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Stok (Eks)</label>
                        <input type="number" name="stok" class="form-control" value="{{ old('stok', $b->stok ?? 20) }}" min="0">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Status Stok</label>
                        <select name="status_stok" class="form-select">
                            <option value="ready" {{ old('status_stok', $b->status_stok ?? 'ready') === 'ready' ? 'selected' : '' }}>Ready Stock</option>
                            <option value="preorder" {{ old('status_stok', $b->status_stok ?? '') === 'preorder' ? 'selected' : '' }}>Pre-Order</option>
                            <option value="habis" {{ old('status_stok', $b->status_stok ?? '') === 'habis' ? 'selected' : '' }}>Habis</option>
                        </select>
                    </div>
                </div>

                <hr>

                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="tersedia_ebook" value="1" id="tersediaEbook" {{ old('tersedia_ebook', $b->tersedia_ebook ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="tersediaEbook">Tersedia E-Book (PDF)</label>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Harga E-Book (Rp)</label>
                    <input type="number" name="harga_ebook" class="form-control" value="{{ old('harga_ebook', $b->harga_ebook ?? '') }}" min="0" placeholder="Contoh: 50000">
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body pt-4">
                <h5 class="card-title pt-0 mb-3"><i class="bi bi-image text-success me-1"></i> Cover & Berkas PDF</h5>
                @if(!empty($b?->cover))
                    <div class="mb-2 text-center">
                        <img src="{{ $b->cover_url }}" alt="Cover" class="rounded border shadow-sm" style="max-height: 180px;">
                    </div>
                @endif
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Cover Buku (JPG/PNG/WebP, maks 4MB)</label>
                    <input type="file" name="cover" class="form-control" accept="image/*">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Preview PDF (Daftar Isi / Bab 1, maks 15MB)</label>
                    <input type="file" name="preview_pdf" class="form-control" accept="application/pdf">
                    @if(!empty($b?->preview_pdf))
                        <small class="text-success d-block mt-1"><i class="bi bi-file-earmark-pdf"></i> Sudah ada file preview PDF</small>
                    @endif
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">File E-Book Penuh (PDF, maks 50MB)</label>
                    <input type="file" name="ebook_pdf" class="form-control" accept="application/pdf">
                    @if(!empty($b?->ebook_pdf))
                        <small class="text-primary d-block mt-1"><i class="bi bi-file-earmark-lock"></i> Sudah ada file E-Book PDF</small>
                    @endif
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body pt-4">
                <h5 class="card-title pt-0 mb-3"><i class="bi bi-sliders text-success me-1"></i> Pengaturan Tayang</h5>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" {{ old('is_active', $b->is_active ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="isActive">Aktif / Tampilkan di Katalog</label>
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeatured" {{ old('is_featured', $b->is_featured ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label" for="isFeatured">Tampilkan di Beranda (Unggulan)</label>
                </div>
                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" name="is_bestseller" value="1" id="isBestseller" {{ old('is_bestseller', $b->is_bestseller ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label" for="isBestseller">Tandai sebagai Bestseller</label>
                </div>

                <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                    <i class="bi bi-save me-1"></i> {{ $b ? 'Simpan Perubahan Buku' : 'Terbitkan ke Katalog' }}
                </button>
                <a href="{{ route('books.index') }}" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
            </div>
        </div>
    </div>
</div>
