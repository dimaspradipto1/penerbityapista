@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <h1>Katalog Buku & E-Book</h1>
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Katalog Buku</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('homepage.katalog') }}" target="_blank" class="btn btn-outline-success">
            <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Katalog Publik
        </a>
        <a href="{{ route('books.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i> Tambah Buku
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-3 my-2">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm mb-0"><div class="card-body py-3">
            <div class="text-muted small">Total Judul Buku</div>
            <div class="fs-4 fw-bold text-dark">{{ $stats['total'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm mb-0"><div class="card-body py-3">
            <div class="text-muted small">Buku Aktif / Tayang</div>
            <div class="fs-4 fw-bold text-success">{{ $stats['aktif'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm mb-0"><div class="card-body py-3">
            <div class="text-muted small">Tersedia E-Book</div>
            <div class="fs-4 fw-bold text-primary">{{ $stats['ebook'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm mb-0"><div class="card-body py-3">
            <div class="text-muted small">Stok Menipis (&le;5)</div>
            <div class="fs-4 fw-bold text-warning">{{ $stats['stok_menipis'] }}</div>
        </div></div>
    </div>
</div>

<div class="card border-0 shadow-sm mt-3">
    <div class="card-body pt-4">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-5">
                <select name="kategori" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('kategori') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="ready" {{ request('status') === 'ready' ? 'selected' : '' }}>Ready Stock</option>
                    <option value="preorder" {{ request('status') === 'preorder' ? 'selected' : '' }}>Pre-Order</option>
                    <option value="habis" {{ request('status') === 'habis' ? 'selected' : '' }}>Habis</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-1">
                @if(request()->hasAny(['q', 'kategori', 'status']))
                    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary w-100"><i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter</a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table id="booksDataTable" class="table table-striped table-bordered table-hover align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th>Buku</th>
                        <th>ISBN &amp; Jenis</th>
                        <th>Harga (Cetak / E-Book)</th>
                        <th>Stok &amp; Status</th>
                        <th>Terjual</th>
                        <th width="130" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($books as $book)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $book->cover_url }}" alt="{{ $book->judul }}" class="rounded border" style="width: 48px; height: 68px; object-fit: cover;">
                                <div>
                                    <div class="fw-semibold text-dark">{{ Str::limit($book->judul, 58) }}</div>
                                    <small class="text-muted d-block">{{ $book->penulis }}</small>
                                    <div class="mt-1 d-flex flex-wrap gap-1">
                                        @if($book->is_featured)<span class="badge" style="background:#dcfce7;color:#166534;font-weight:600;">Unggulan</span>@endif
                                        @if($book->is_bestseller)<span class="badge" style="background:#fef3c7;color:#92400e;font-weight:600;"><i class="bi bi-star-fill me-1"></i>Bestseller</span>@endif
                                        @if(!$book->is_active)<span class="badge" style="background:#e2e8f0;color:#334155;font-weight:600;">Draft</span>@endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="small fw-semibold text-dark">{{ $book->isbn ?: 'Proses ISBN' }}</div>
                            <span class="badge" style="background:#f1f5f9;color:#1e293b;border:1px solid #cbd5e1;font-weight:600;">{{ $book->jenis_buku }}</span>
                            @if($book->bidang_ilmu)
                                <div class="small text-muted mt-1">{{ $book->bidang_ilmu }}</div>
                            @endif
                        </td>
                        <td>
                            @if($book->tersedia_cetak)
                                <div class="small text-dark">
                                    <strong>Cetak:</strong> Rp {{ number_format($book->harga_cetak_aktif, 0, ',', '.') }}
                                    @if($book->persen_diskon > 0)
                                        <span class="text-decoration-line-through text-muted ms-1">Rp {{ number_format($book->harga_cetak, 0, ',', '.') }}</span>
                                    @endif
                                </div>
                            @endif
                            @if($book->tersedia_ebook)
                                <div class="small text-primary fw-semibold">
                                    <strong>E-Book:</strong> Rp {{ number_format($book->harga_ebook ?? 0, 0, ',', '.') }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="small fw-semibold text-dark">Stok: {{ $book->stok }} eks</div>
                            @if($book->status_stok === 'ready')
                                <span class="badge bg-success text-white">Ready Stock</span>
                            @elseif($book->status_stok === 'preorder')
                                <span class="badge bg-warning text-dark">Pre-Order</span>
                            @else
                                <span class="badge bg-danger text-white">Habis</span>
                            @endif
                        </td>
                        <td>
                            <span class="fw-semibold text-dark">{{ $book->terjual }}</span>
                            <div class="small text-muted">{{ $book->views }} views</div>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('homepage.buku.detail', $book->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Lihat">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus buku ini dari katalog?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#booksDataTable').DataTable({
        pageLength: 10,
        order: [],
        columnDefs: [{ orderable: false, targets: [5] }],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ buku",
            infoEmpty: "Belum ada data buku",
            zeroRecords: "Tidak ada buku yang cocok",
            paginate: { previous: "Sebelumnya", next: "Berikutnya" }
        }
    });
});
</script>
@endpush
