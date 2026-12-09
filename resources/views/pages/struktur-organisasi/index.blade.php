@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h1 class="mb-1">Profil dan Struktur Pimpinan</h1>
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Profil dan Struktur Pimpinan</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('homepage.struktur-organisasi') }}" target="_blank" class="btn btn-outline-success rounded-3 px-3">
            <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman Depan
        </a>
        <a href="{{ route('struktur-organisasi.create') }}" class="btn btn-success rounded-3 px-3 shadow-sm" style="background: #046B26; border-color: #046B26;">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Kartu Pimpinan
        </a>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger rounded-3 mb-4">
        <strong class="d-block mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Periksa kembali inputan Anda:</strong>
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- ══════════════════════════════════════════════════════════════════
     BAGIAN 0: UPLOAD GAMBAR BAGAN STRUKTUR PENERBIT
══════════════════════════════════════════════════════════════════ --}}
@php
    $baganPath = $struktur?->url_struktur ?: 'uploads/struktur/struktur-penerbit-yapista.jpg';
    $baganPreviewUrl = file_exists(public_path($baganPath))
        ? asset($baganPath)
        : (str_starts_with($baganPath, 'storage/') ? route('book.media', ['path' => ltrim(substr($baganPath, 8), '/')]) : asset('uploads/struktur/struktur-penerbit-yapista.jpg'));
@endphp
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between flex-wrap gap-2" style="border-top: 3px solid #FED802; border-radius: 16px 16px 0 0;">
        <div>
            <h5 class="mb-0 fw-bold text-dark">
                <i class="bi bi-diagram-3-fill text-success me-2"></i>Gambar Bagan Struktur Penerbit (Interaktif di Frontend)
            </h5>
            <small class="text-muted">Unggah gambar bagan struktur organisasi. Pengunjung dapat mengarahkan kursor / mengklik kartu pada gambar untuk melihat zoom dan detail masing-masing pengurus.</small>
        </div>
    </div>
    <div class="card-body p-4">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <div class="p-2 bg-light rounded-4 border text-center">
                    <img src="{{ $baganPreviewUrl }}" alt="Bagan Struktur Penerbit" class="img-fluid rounded-3 shadow-sm" style="max-height: 360px; width: auto;">
                </div>
            </div>
            <div class="col-lg-5">
                <form action="{{ route('struktur-organisasi.bagan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="url_struktur" class="form-label fw-semibold">Upload / Ganti Gambar Struktur <span class="text-danger">*</span></label>
                        <input type="file" id="url_struktur" name="url_struktur" class="form-control" accept="image/png,image/jpeg,image/webp" required>
                        <div class="form-text">Format: JPG, PNG, WebP (Maks. 10 MB).</div>
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-semibold py-2" style="background: #046B26; border-color: #046B26;">
                        <i class="bi bi-cloud-arrow-up-fill me-1"></i> Upload &amp; Simpan Gambar Struktur
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════════
     BAGIAN 1: KARTU PROFIL PIMPINAN UTAMA & HALAMAN DETAIL
══════════════════════════════════════════════════════════════════ --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between flex-wrap gap-2" style="border-top: 3px solid #046B26; border-radius: 16px 16px 0 0;">
        <div>
            <h5 class="mb-0 fw-bold text-dark">
                <i class="bi bi-person-badge-fill text-success me-2"></i>1. Kartu Profil Pimpinan Utama (Dengan Halaman Detail)
            </h5>
            <small class="text-muted">Menampilkan foto pimpinan beserta tombol "Detail" untuk membuka halaman biografi lengkap pimpinan.</small>
        </div>
        <a href="{{ route('struktur-organisasi.create') }}" class="btn btn-sm btn-success rounded-pill px-3" style="background: #046B26; border-color: #046B26;">
            <i class="bi bi-plus-lg me-1"></i> Tambah Pimpinan
        </a>
    </div>

    <div class="card-body p-4">
        @php
            $barisLabels = [
                1 => 'Baris 1 — Pelindung, Pengarah, Penanggung Jawab & Direktur Penerbit',
                2 => 'Baris 2 — Divisi Redaksi / Editorial, Sekretaris & Reviewer',
                3 => 'Baris 3 — Produksi, Pemasaran, Administrasi & Desain Website',
            ];
        @endphp

        @foreach($barisLabels as $barisNum => $barisTitle)
            @php
                $items = $pimpinansByBaris->get($barisNum, collect());
            @endphp
            <div class="mb-4 last-mb-0">
                <div class="d-flex align-items-center justify-content-between bg-light rounded-3 px-3 py-2 mb-3 border">
                    <span class="fw-bold text-dark small">
                        <i class="bi bi-layers-fill text-success me-1"></i> {{ $barisTitle }} ({{ $items->count() }} Pimpinan)
                    </span>
                    <a href="{{ route('struktur-organisasi.create', ['baris' => $barisNum]) }}" class="btn btn-sm btn-link text-success text-decoration-none p-0 fw-semibold">
                        <i class="bi bi-plus-circle me-1"></i>Tambah di Baris {{ $barisNum }}
                    </a>
                </div>

                <div class="row g-3">
                    @forelse($items as $pimpinan)
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="border rounded-4 p-3 h-100 d-flex flex-column justify-content-between bg-white shadow-xs text-center">
                                <div>
                                    <div class="position-relative d-block mb-3 bg-light rounded-3 p-2 border">
                                        <img src="{{ $pimpinan->foto_url }}"
                                             alt="{{ $pimpinan->nama }}"
                                             class="img-fluid rounded-3"
                                             style="width: 100%; max-height: 290px; height: auto; object-fit: contain;">
                                        <span class="position-absolute top-0 end-0 m-2 badge rounded-pill {{ $pimpinan->is_active ? 'bg-success' : 'bg-secondary' }}" style="font-size: 10px;">
                                            {{ $pimpinan->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1" style="font-size: 14.5px; line-height: 1.35;">{{ $pimpinan->nama }}</h6>
                                    <p class="text-muted small mb-2" style="font-size: 12px; line-height: 1.4;">{{ $pimpinan->jabatan }}</p>
                                    <p class="text-secondary small mb-3" style="font-size: 11.5px;">
                                        @if(!empty($pimpinan->biografi))
                                            <span class="text-success"><i class="bi bi-check-circle-fill me-1"></i>Biografi Detail Terisi</span>
                                        @else
                                            <span class="text-warning"><i class="bi bi-exclamation-circle me-1"></i>Biografi Belum Diisi</span>
                                        @endif
                                    </p>
                                </div>

                                <div class="d-flex justify-content-center gap-1 pt-2 border-top">
                                    <a href="{{ route('homepage.pimpinan.detail', $pimpinan->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-3" title="Lihat Halaman Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('struktur-organisasi.edit', $pimpinan->id) }}" class="btn btn-sm btn-success rounded-3 flex-grow-1" style="background: #046B26; border-color: #046B26;">
                                        <i class="bi bi-pencil-square me-1"></i> Edit & Detail
                                    </a>
                                    <form action="{{ route('struktur-organisasi.destroy', $pimpinan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus profil {{ addslashes($pimpinan->nama) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="text-muted small py-2 ps-2">Belum ada pimpinan pada baris ini.</div>
                        </div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</div>


@endsection
