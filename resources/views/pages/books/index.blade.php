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
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul, penulis, atau ISBN...">
            </div>
            <div class="col-md-3">
                <select name="kategori" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('kategori') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="ready" {{ request('status') === 'ready' ? 'selected' : '' }}>Ready Stock</option>
                    <option value="preorder" {{ request('status') === 'preorder' ? 'selected' : '' }}>Pre-Order</option>
                    <option value="habis" {{ request('status') === 'habis' ? 'selected' : '' }}>Habis</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Cari</button>
                @if(request()->hasAny(['q', 'kategori', 'status']))
                    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Buku</th>
                        <th>ISBN & Jenis</th>
                        <th>Harga (Cetak / E-Book)</th>
                        <th>Stok & Status</th>
                        <th>Terjual</th>
                        <th width="130" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $book->cover_url }}" alt="{{ $book->judul }}" class="rounded border" style="width: 48px; height: 68px; object-fit: cover;">
                                <div>
                                    <div class="fw-semibold text-dark">{{ Str::limit($book->judul, 58) }}</div>
                                    <small class="text-muted d-block">{{ $book->penulis }}</small>
                                    <div class="mt-1 d-flex flex-wrap gap-1">
                                        @if($book->is_featured)<span class="badge bg-success-subtle text-success">Unggulan</span>@endif
                                        @if($book->is_bestseller)<span class="badge bg-warning-subtle text-warning-emphasis">Bestseller</span>@endif
                                        @if(!$book->is_active)<span class="badge bg-secondary">Draft</span>@endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="small fw-semibold">{{ $book->isbn ?: 'Proses ISBN' }}</div>
                            <span class="badge bg-light text-dark border">{{ $book->jenis_buku }}</span>
                            @if($book->bidang_ilmu)
                                <div class="small text-muted mt-1">{{ $book->bidang_ilmu }}</div>
                            @endif
                        </td>
                        <td>
                            @if($book->tersedia_cetak)
                                <div class="small">
                                    <strong>Cetak:</strong> Rp {{ number_format($book->harga_cetak_aktif, 0, ',', '.') }}
                                    @if($book->persen_diskon > 0)
                                        <span class="text-decoration-line-through text-muted ms-1">Rp {{ number_format($book->harga_cetak, 0, ',', '.') }}</span>
                                    @endif
                                </div>
                            @endif
                            @if($book->tersedia_ebook)
                                <div class="small text-primary">
                                    <strong>E-Book:</strong> Rp {{ number_format($book->harga_ebook ?? 0, 0, ',', '.') }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="small fw-semibold">Stok: {{ $book->stok }} eks</div>
                            @if($book->status_stok === 'ready')
                                <span class="badge bg-success">Ready Stock</span>
                            @elseif($book->status_stok === 'preorder')
                                <span class="badge bg-warning text-dark">Pre-Order</span>
                            @else
                                <span class="badge bg-danger">Habis</span>
                            @endif
                        </td>
                        <td>
                            <span class="fw-semibold">{{ $book->terjual }}</span>
                            <div class="small text-muted">{{ $book->views }} views</div>
                        </td>
                        <td class="text-end">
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
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">Belum ada data buku. Klik <strong>Tambah Buku</strong> untuk mulai mengisi katalog.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $books->links() }}
        </div>
    </div>
</div>
@endsection
