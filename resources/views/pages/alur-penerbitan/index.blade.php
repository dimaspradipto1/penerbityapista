@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Alur Penerbitan Buku</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Alur Penerbitan</li>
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
                <h5 class="card-title pt-0 mb-3"><i class="bi bi-plus-circle text-success me-1"></i> Tambah Langkah Baru</h5>
                <form action="{{ route('alur-penerbitan.store') }}" method="POST">
                    @csrf
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label fw-semibold">Langkah Ke <span class="text-danger">*</span></label>
                            <input type="number" name="urutan" class="form-control" value="{{ ($items->max('urutan') ?? 0) + 1 }}" min="1" required>
                        </div>
                        <div class="col-8">
                            <label class="form-label fw-semibold">Ikon Bootstrap</label>
                            <input type="text" name="icon" class="form-control" value="bi-check-circle" placeholder="bi-pencil-square">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Langkah <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Penulisan Naskah" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi Singkat <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan proses pada tahap ini..." required></textarea>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="createAlurActive" checked>
                        <label class="form-check-label" for="createAlurActive">Tampilkan di Beranda</label>
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-semibold">
                        <i class="bi bi-save me-1"></i> Simpan Langkah
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body pt-4">
                <h5 class="card-title pt-0 mb-3">Daftar Langkah Alur Penerbitan ({{ $items->count() }})</h5>
                <div class="table-responsive">
                    <table id="alurDataTable" class="table table-striped table-bordered table-hover align-middle w-100">
                        <thead class="table-light">
                            <tr>
                                <th width="70">Step</th>
                                <th>Judul &amp; Deskripsi</th>
                                <th width="90">Status</th>
                                <th width="120" class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                            <tr>
                                <td class="text-center">
                                    <span class="badge rounded-pill" style="background:#FED802;color:#023814;font-weight:800;font-size:0.85rem;padding:6px 11px;">
                                        {{ $item->urutan }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">
                                        <i class="bi {{ $item->icon ?: 'bi-check-circle' }} text-success me-1"></i>
                                        {{ $item->judul }}
                                    </div>
                                    <small class="text-muted">{{ $item->deskripsi }}</small>
                                </td>
                                <td>
                                    @if($item->is_active)
                                        <span class="badge bg-success text-white">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary text-white">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editAlur{{ $item->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('alur-penerbitan.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus langkah ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @foreach($items as $item)
                <div class="modal fade" id="editAlur{{ $item->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('alur-penerbitan.update', $item) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Langkah {{ $item->urutan }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row g-2 mb-3">
                                        <div class="col-4">
                                            <label class="form-label fw-semibold">Langkah Ke</label>
                                            <input type="number" name="urutan" class="form-control" value="{{ $item->urutan }}" min="1" required>
                                        </div>
                                        <div class="col-8">
                                            <label class="form-label fw-semibold">Ikon Bootstrap</label>
                                            <input type="text" name="icon" class="form-control" value="{{ $item->icon }}">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Judul Langkah</label>
                                        <input type="text" name="judul" class="form-control" value="{{ $item->judul }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Deskripsi</label>
                                        <textarea name="deskripsi" class="form-control" rows="3" required>{{ $item->deskripsi }}</textarea>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editAlurActive{{ $item->id }}" {{ $item->is_active ? 'checked' : '' }}>
                                        <label class="form-check-label" for="editAlurActive{{ $item->id }}">Tampilkan di Beranda</label>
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
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#alurDataTable').DataTable({
        pageLength: 10,
        order: [[0, 'asc']],
        columnDefs: [{ orderable: false, targets: [3] }],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ langkah",
            infoEmpty: "Belum ada langkah alur penerbitan",
            zeroRecords: "Tidak ada data yang cocok",
            paginate: { previous: "Sebelumnya", next: "Berikutnya" }
        }
    });
});
</script>
@endpush
