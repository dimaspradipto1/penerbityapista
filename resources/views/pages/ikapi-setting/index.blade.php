@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Tanda Anggota IKAPI</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item">Beranda</li>
            <li class="breadcrumb-item active">Tanda Anggota IKAPI</li>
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
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body pt-4">
                <h5 class="card-title pt-0 mb-3"><i class="bi bi-patch-check-fill text-success me-1"></i> Pengaturan Sertifikat IKAPI</h5>
                <form action="{{ route('ikapi-setting.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Seksi <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" value="{{ old('judul', $setting->judul) }}" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nomor Anggota</label>
                            <input type="text" name="nomor_anggota" class="form-control" value="{{ old('nomor_anggota', $setting->nomor_anggota) }}" placeholder="No. 014/KEPRI/2024">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Masa Berlaku</label>
                            <input type="text" name="masa_berlaku" class="form-control" value="{{ old('masa_berlaku', $setting->masa_berlaku) }}" placeholder="Berlaku s/d 30 November 2026">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Penerbit / Yayasan</label>
                        <input type="text" name="nama_penerbit" class="form-control" value="{{ old('nama_penerbit', $setting->nama_penerbit) }}" placeholder="Yayasan Pendidikan Ibnu Sina (YAPISTA)">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi Singkat</label>
                        <textarea name="deskripsi" class="form-control" rows="2">{{ old('deskripsi', $setting->deskripsi) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Upload Gambar Sertifikat IKAPI (JPG/PNG/WebP, maks 10MB)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar sertifikat.</small>
                    </div>
                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="ikapiActive" {{ old('is_active', $setting->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="ikapiActive">Tampilkan di Beranda (di bawah Mengapa Memilih Penerbit)</label>
                    </div>
                    <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body pt-4 text-center">
                <h5 class="card-title pt-0 mb-3 text-start"><i class="bi bi-eye text-success me-1"></i> Pratinjau Sertifikat Saat Ini</h5>
                @if($setting->gambar_url)
                    <img src="{{ $setting->gambar_url }}" alt="{{ $setting->judul }}" class="img-fluid rounded-3 border shadow-sm" style="max-height: 440px;">
                @else
                    <div class="p-5 bg-light rounded text-muted">Belum ada gambar sertifikat yang diunggah.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
