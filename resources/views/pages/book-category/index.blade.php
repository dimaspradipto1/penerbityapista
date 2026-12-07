@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Kategori Buku</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item">Toko & Katalog Buku</li>
            <li class="breadcrumb-item active">Kategori Buku</li>
        </ol>
    </nav>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body pt-4">
                <h5 class="card-title pt-0 mb-3"><i class="bi bi-plus-circle text-success me-1"></i> Tambah Kategori Baru</h5>
                <form action="{{ route('book-category.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Buku Ajar" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ikon Bootstrap</label>
                        <input type="text" name="icon" class="form-control" value="bi-book" placeholder="bi-book">
                        <small class="text-muted">Contoh: <code>bi-journal-bookmark-fill</code>, <code>bi-book-half</code></small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi Singkat</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Keterangan kategori buku..."></textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Urutan</label>
                            <input type="number" name="urutan" class="form-control" value="0" min="0">
                        </div>
                        <div class="col-6 d-flex align-items-end pb-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="createActive" checked>
                                <label class="form-check-label" for="createActive">Aktif</label>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success w-100"><i class="bi bi-save me-1"></i> Simpan Kategori</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body pt-4">
                <h5 class="card-title pt-0 mb-3">Daftar Kategori Buku ({{ $categories->count() }})</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="50">#</th>
                                <th>Kategori</th>
                                <th>Jumlah Buku</th>
                                <th>Status</th>
                                <th width="160" class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $cat)
                            <tr>
                                <td>{{ $cat->urutan }}</td>
                                <td>
                                    <div class="fw-semibold"><i class="bi {{ $cat->icon ?: 'bi-book' }} text-success me-1"></i> {{ $cat->name }}</div>
                                    @if($cat->description)
                                        <small class="text-muted">{{ Str::limit($cat->description, 75) }}</small>
                                    @endif
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $cat->books_count }} buku</span></td>
                                <td>
                                    @if($cat->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editCat{{ $cat->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('book-category.destroy', $cat) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>

                            <div class="modal fade" id="editCat{{ $cat->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('book-category.update', $cat) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Kategori: {{ $cat->name }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Nama Kategori</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $cat->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Ikon Bootstrap</label>
                                                    <input type="text" name="icon" class="form-control" value="{{ $cat->icon }}">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Deskripsi</label>
                                                    <textarea name="description" class="form-control" rows="2">{{ $cat->description }}</textarea>
                                                </div>
                                                <div class="row g-2">
                                                    <div class="col-6">
                                                        <label class="form-label fw-semibold">Urutan</label>
                                                        <input type="number" name="urutan" class="form-control" value="{{ $cat->urutan }}" min="0">
                                                    </div>
                                                    <div class="col-6 d-flex align-items-end pb-2">
                                                        <div class="form-check form-switch">
                                                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editActive{{ $cat->id }}" {{ $cat->is_active ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="editActive{{ $cat->id }}">Aktif</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada kategori buku.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
