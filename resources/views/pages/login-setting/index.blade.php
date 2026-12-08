@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Pengaturan Halaman Login</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item">Pengaturan &amp; Administrator</li>
            <li class="breadcrumb-item active">Pengaturan Login</li>
            <li class="ms-auto list-unstyled"><a href="{{ route('login') }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat Halaman Login</a></li>
        </ol>
    </nav>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger" role="alert">
        <strong>Periksa kembali pengaturan:</strong>
        <ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<form action="{{ route('auth-settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0"><i class="bi bi-image me-2 text-primary"></i>Identitas &amp; Foto Login</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Logo</label>
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ $settings->logo_url }}" alt="Logo login" class="rounded border bg-light p-2" style="width:64px;height:64px;object-fit:contain">
                        <input type="file" name="logo" class="form-control" accept=".png,.jpg,.jpeg,.webp,.svg">
                    </div>
                    @if($settings->logo)
                        <label class="form-check mt-2"><input class="form-check-input" type="checkbox" name="remove_logo" value="1"> Hapus logo khusus</label>
                    @endif
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Foto latar belakang</label>
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ $settings->background_image_url }}" alt="Latar login" class="rounded border" style="width:104px;height:64px;object-fit:cover">
                        <input type="file" name="background_image" class="form-control" accept=".png,.jpg,.jpeg,.webp">
                    </div>
                    @if($settings->background_image)
                        <label class="form-check mt-2"><input class="form-check-input" type="checkbox" name="remove_background_image" value="1"> Kembali ke foto bawaan</label>
                    @endif
                </div>
                <div class="col-md-6">
                    <label for="brand_title" class="form-label">Judul brand</label>
                    <input id="brand_title" name="brand_title" class="form-control" maxlength="100" required value="{{ old('brand_title', $settings->brand_title) }}">
                </div>
                <div class="col-md-6">
                    <label for="brand_subtitle" class="form-label">Subjudul brand</label>
                    <input id="brand_subtitle" name="brand_subtitle" class="form-control" maxlength="150" value="{{ old('brand_subtitle', $settings->brand_subtitle) }}">
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0"><i class="bi bi-input-cursor-text me-2 text-primary"></i>Teks &amp; Form Login</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                @foreach([
                    'form_badge' => ['Label kecil', 60],
                    'form_title' => ['Judul form', 100],
                    'form_description' => ['Deskripsi form', 200],
                    'email_label' => ['Label email', 60],
                    'email_placeholder' => ['Placeholder email', 100],
                    'password_label' => ['Label kata sandi', 60],
                    'password_placeholder' => ['Placeholder kata sandi', 100],
                    'remember_label' => ['Teks ingat saya', 80],
                    'submit_label' => ['Teks tombol masuk', 50],
                    'alumni_title' => ['Judul tautan alumni/mitra', 120],
                    'alumni_description' => ['Deskripsi tautan alumni/mitra', 150],
                ] as $key => [$label, $max])
                    <div class="col-md-6">
                        <label for="{{ $key }}" class="form-label">{{ $label }}</label>
                        <input id="{{ $key }}" name="{{ $key }}" class="form-control" maxlength="{{ $max }}" required value="{{ old($key, $settings->$key) }}">
                    </div>
                @endforeach
                <div class="col-12">
                    <label class="form-check">
                        <input class="form-check-input" type="checkbox" name="alumni_visible" value="1" @checked(old('alumni_visible', $settings->alumni_visible))>
                        Tampilkan tautan alumni dan mitra di halaman login
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0"><i class="bi bi-palette me-2 text-primary"></i>Warna Halaman</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                @foreach(['primary_color' => 'Warna utama', 'accent_color' => 'Warna aksen', 'panel_color' => 'Warna panel form'] as $key => $label)
                    <div class="col-sm-4">
                        <label for="{{ $key }}" class="form-label">{{ $label }}</label>
                        <div class="input-group">
                            <input id="{{ $key }}" type="color" class="form-control form-control-color" name="{{ $key }}" value="{{ old($key, $settings->$key) }}" title="{{ $label }}">
                            <span class="input-group-text font-monospace color-value">{{ old($key, $settings->$key) }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between gap-2 mb-4">
        <button type="submit" form="reset-login" class="btn btn-outline-danger" onclick="return confirm('Kembalikan pengaturan login ke standar?')">
            <i class="bi bi-arrow-counterclockwise me-1"></i>Reset ke Standar Awal
        </button>
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Simpan Pengaturan Login</button>
    </div>
</form>
<form id="reset-login" action="{{ route('auth-settings.reset') }}" method="POST" class="d-none">@csrf</form>
<script>
    document.querySelectorAll('.form-control-color').forEach((input) => {
        input.addEventListener('input', () => {
            input.parentElement.querySelector('.color-value').textContent = input.value.toUpperCase();
        });
    });
</script>
@endsection
