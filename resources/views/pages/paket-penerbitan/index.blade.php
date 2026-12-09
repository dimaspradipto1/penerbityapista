@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <h1>Paket Penerbitan</h1>
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item">Untuk Penulis</li>
                <li class="breadcrumb-item active">Paket Penerbitan</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('homepage.paket-penerbitan') }}" target="_blank" class="btn btn-outline-success rounded-pill px-3">
            <i class="bi bi-box-arrow-up-right me-1"></i> Lihat di Frontend
        </a>
        <button type="button" class="btn btn-success rounded-pill px-4 fw-semibold" data-bs-toggle="modal" data-bs-target="#addPaketModal">
            <i class="bi bi-plus-circle me-1"></i> Tambah Paket
        </button>
    </div>
</div>

<section class="section mt-3">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Periksa kembali isian berikut:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle datatable" id="paketTable">
                    <thead class="table-light">
                        <tr>
                            <th width="60" class="text-center">Urutan</th>
                            <th>Nama Paket</th>
                            <th width="160">Harga</th>
                            <th>Keterangan &amp; Fasilitas</th>
                            <th width="120" class="text-center">Status</th>
                            <th width="130" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pakets as $paket)
                        <tr>
                            <td class="text-center fw-bold">{{ $paket->urutan }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $paket->nama_paket }}</div>
                                @if($paket->subjudul)
                                    <div class="small text-muted">{{ $paket->subjudul }}</div>
                                @endif
                                <div class="mt-1 d-flex flex-wrap gap-1">
                                    @if($paket->badge)
                                        <span class="badge" style="background:#fef3c7;color:#92400e;font-weight:700;">{{ $paket->badge }}</span>
                                    @endif
                                    @if($paket->termasuk_hki)
                                        <span class="badge" style="background:#fee2e2;color:#991b1b;font-weight:700;">+ HKI</span>
                                    @endif
                                    @if($paket->is_featured)
                                        <span class="badge" style="background:#dcfce7;color:#166534;font-weight:700;">Highlight</span>
                                    @endif
                                </div>
                            </td>
                            <td class="fw-bold text-success fs-6 text-nowrap">
                                Rp {{ number_format($paket->harga, 0, ',', '.') }}
                            </td>
                            <td class="small">
                                @if($paket->keterangan_cetak)
                                    <div class="text-dark mb-1">{{ $paket->keterangan_cetak }}</div>
                                @endif
                                <span class="badge" style="background:#e0f2fe;color:#075985;font-weight:600;">
                                    {{ count($paket->fasilitas_list) }} Fasilitas
                                </span>
                            </td>
                            <td class="text-center">
                                @if($paket->is_active)
                                    <span class="badge" style="background:#dcfce7;color:#166534;font-weight:700;">Aktif</span>
                                @else
                                    <span class="badge" style="background:#f1f5f9;color:#475569;font-weight:700;">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#editPaketModal{{ $paket->id }}" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('paket-penerbitan.destroy', $paket) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus paket {{ $paket->nama_paket }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- Modal Tambah Paket --}}
<div class="modal fade" id="addPaketModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('paket-penerbitan.store') }}" method="POST" class="modal-content rounded-4 border-0">
            @csrf
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-1"></i> Tambah Paket Penerbitan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Paket <span class="text-danger">*</span></label>
                        <input type="text" name="nama_paket" class="form-control" placeholder="Contoh: Paket Standar" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Subjudul</label>
                        <input type="text" name="subjudul" class="form-control" placeholder="Contoh: Naskah Siap Terbit">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="harga" class="form-control" min="0" value="1000000" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Label Badge (Opsional)</label>
                        <input type="text" name="badge" class="form-control" placeholder="Contoh: Rekomendasi • + HKI">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Urutan</label>
                        <input type="number" name="urutan" class="form-control" min="1" value="{{ $pakets->count() + 1 }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Keterangan Cetak / Eksemplar</label>
                        <textarea name="keterangan_cetak" class="form-control" rows="2" placeholder="Contoh: Cetak 3 eksemplar untuk penulis jika halaman kurang dari 200, 2 eksemplar jika lebih dari 200."></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Daftar Fasilitas (1 baris = 1 fasilitas) <span class="text-danger">*</span></label>
                        <textarea name="fasilitas_text" class="form-control" rows="7" required>ISBN Perpusnas
Terarsip di Perpustakaan Nasional dan Daerah
Similarity Naskah 20%
FREE Full Naskah Buku (Format PDF)
FREE Desain Cover dan Layout Naskah
FREE e-Sertifikat Penulis
FREE Index Google Scholar</textarea>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="termasuk_hki" value="1" id="addHki">
                            <label class="form-check-label fw-semibold" for="addHki">Termasuk HKI</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="addFeatured">
                            <label class="form-check-label fw-semibold" for="addFeatured">Highlight / Unggulan</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="addActive" checked>
                            <label class="form-check-label fw-semibold" for="addActive">Tampilkan (Aktif)</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success fw-semibold px-4">Simpan Paket</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Paket --}}
@foreach($pakets as $paket)
<div class="modal fade" id="editPaketModal{{ $paket->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('paket-penerbitan.post-update', $paket) }}" method="POST" class="modal-content rounded-4 border-0">
            @csrf
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-1"></i> Edit {{ $paket->nama_paket }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Paket <span class="text-danger">*</span></label>
                        <input type="text" name="nama_paket" class="form-control" value="{{ $paket->nama_paket }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Subjudul</label>
                        <input type="text" name="subjudul" class="form-control" value="{{ $paket->subjudul }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="harga" class="form-control" min="0" value="{{ $paket->harga }}" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Label Badge (Opsional)</label>
                        <input type="text" name="badge" class="form-control" value="{{ $paket->badge }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Urutan</label>
                        <input type="number" name="urutan" class="form-control" min="1" value="{{ $paket->urutan }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Keterangan Cetak / Eksemplar</label>
                        <textarea name="keterangan_cetak" class="form-control" rows="2">{{ $paket->keterangan_cetak }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Daftar Fasilitas (1 baris = 1 fasilitas) <span class="text-danger">*</span></label>
                        <textarea name="fasilitas_text" class="form-control" rows="8" required>{{ implode("\n", $paket->fasilitas_list) }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="termasuk_hki" value="1" id="editHki{{ $paket->id }}" {{ $paket->termasuk_hki ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="editHki{{ $paket->id }}">Termasuk HKI</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="editFeatured{{ $paket->id }}" {{ $paket->is_featured ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="editFeatured{{ $paket->id }}">Highlight / Unggulan</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editActive{{ $paket->id }}" {{ $paket->is_active ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="editActive{{ $paket->id }}">Tampilkan (Aktif)</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success fw-semibold px-4">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection
