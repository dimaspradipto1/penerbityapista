@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Edit Mitra</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('partner.index') }}">Mitra &amp; Jejaring</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Periksa kembali data Anda:</strong>
        <ul class="mb-0 mt-1 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-lg-8 col-md-10">
        <div class="card shadow-sm">
            <div class="card-header py-3 bg-white border-bottom">
                <h5 class="mb-0 fw-semibold text-dark">
                    <i class="bi bi-building text-warning me-2"></i>Form Edit Mitra
                </h5>
            </div>
            <div class="card-body pt-4">
                <form action="{{ route('partner.post-update', $partner->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">Nama Mitra <span class="text-danger">*</span></label>
                        <input type="text" id="nama" name="nama"
                               class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama', $partner->nama) }}" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="kategori" class="form-label fw-semibold">Kategori Hubungan <span class="text-danger">*</span></label>
                        <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                            @foreach(\App\Models\Partner::CATEGORIES as $value => $label)
                                <option value="{{ $value }}" {{ old('kategori', $partner->kategori) === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">Pilih “Mitra Kerja Sama” hanya jika hubungan kerja sama sudah terkonfirmasi.</div>
                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="logo" class="form-label fw-semibold">
                            Ganti Logo <span class="badge bg-secondary fw-normal ms-1" style="font-size:10px">Opsional</span>
                        </label>
                        @if($partner->logo_url)
                            <div class="mb-2">
                                <img src="{{ $partner->logo_url }}" alt="{{ $partner->nama }}" style="max-height:70px;object-fit:contain;border:1px solid #dee2e6;border-radius:6px;padding:4px;">
                            </div>
                        @endif
                        <input type="file" id="logo" name="logo"
                               class="form-control @error('logo') is-invalid @enderror"
                               accept="image/jpg,image/jpeg,image/png,image/webp,image/svg+xml"
                               onchange="previewLogo(this)">
                        <div class="form-text">Kosongkan jika tidak ingin mengganti logo. Format: JPG, PNG, WebP, SVG. Maks: 20 MB.</div>
                        @error('logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div id="previewWrap" class="mt-2 d-none">
                            <img id="previewImg" src="" alt="Preview" style="max-height:70px;object-fit:contain;border:1px solid #046B26;border-radius:6px;padding:4px;">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-5">
                            <label for="urutan" class="form-label fw-semibold">Urutan Tampil</label>
                            <input type="number" id="urutan" name="urutan" min="0"
                                   class="form-control @error('urutan') is-invalid @enderror"
                                   value="{{ old('urutan', $partner->urutan) }}">
                            @error('urutan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-7 d-flex align-items-center" style="padding-top:28px">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="aktif" name="aktif" value="1"
                                       {{ old('aktif', $partner->aktif) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="aktif">
                                    Aktifkan (tampil di homepage)
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 pt-2 border-top">
                        <a href="{{ route('partner.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-success fw-semibold">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewLogo(input) {
    const wrap = document.getElementById('previewWrap');
    const img = document.getElementById('previewImg');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { img.src = e.target.result; wrap.classList.remove('d-none'); };
        reader.readAsDataURL(input.files[0]);
    } else {
        wrap.classList.add('d-none');
    }
}
</script>
@endpush
