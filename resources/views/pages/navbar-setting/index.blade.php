@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Pengaturan Navbar Frontend &amp; Admin</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item">Pengaturan &amp; Administrator</li>
            <li class="breadcrumb-item active">Pengaturan Navbar</li>
            <li class="ms-auto list-unstyled"><a href="{{ route('homepage') }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat Website</a></li>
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

<form action="{{ route('navbar-settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row g-4">
        <div class="col-xl-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3"><h5 class="mb-0"><i class="bi bi-globe me-2 text-success"></i>Identitas Navbar Frontend</h5></div>
                <div class="card-body">
                    <label class="form-label fw-semibold">Logo website</label>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="{{ $settings->logo_url }}" alt="Logo frontend" class="rounded border bg-light p-2" style="width:58px;height:58px;object-fit:contain">
                        <input type="file" name="logo" class="form-control" accept=".png,.jpg,.jpeg,.webp,.svg">
                    </div>
                    @if($settings->logo)<label class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remove_logo" value="1"> Gunakan logo bawaan</label>@endif
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul brand frontend</label>
                        <input id="judul" name="judul" class="form-control" maxlength="80" required value="{{ old('judul', $settings->judul) }}">
                    </div>
                    <div class="mb-4">
                        <label for="subjudul" class="form-label">Subjudul frontend</label>
                        <input id="subjudul" name="subjudul" class="form-control" maxlength="120" value="{{ old('subjudul', $settings->subjudul) }}">
                    </div>
                    <hr>
                    <label class="form-label fw-semibold">Logo panel admin</label>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="{{ $settings->admin_logo_url }}" alt="Logo admin" class="rounded border bg-light p-2" style="width:58px;height:58px;object-fit:contain">
                        <input type="file" name="admin_logo" class="form-control" accept=".png,.jpg,.jpeg,.webp,.svg">
                    </div>
                    @if($settings->admin_logo)<label class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remove_admin_logo" value="1"> Gunakan logo bawaan</label>@endif
                    <label for="admin_judul" class="form-label">Judul brand admin</label>
                    <input id="admin_judul" name="admin_judul" class="form-control" maxlength="80" required value="{{ old('admin_judul', $settings->admin_judul) }}">
                </div>
            </div>
        </div>

        <div class="col-xl-7">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3"><h5 class="mb-0"><i class="bi bi-list me-2 text-success"></i>Menu &amp; Visibilitas</h5></div>
                <div class="card-body">
                    @php
                        $menuLabels = [
                            'beranda' => 'Menu beranda',
                            'profil' => 'Menu profil',
                            'katalog' => 'Menu katalog buku',
                            'penulis' => 'Menu untuk penulis',
                            'informasi' => 'Menu informasi',
                            'pesanan' => 'Menu cek pesanan',
                            'kontak' => 'Menu kontak',
                        ];
                    @endphp
                    <div class="row g-3">
                        @foreach($menuLabels as $key => $label)
                            <div class="col-md-6">
                                <div class="border rounded-3 p-3 h-100">
                                    <label for="label-{{ $key }}" class="form-label small fw-semibold">{{ $label }}</label>
                                    <input id="label-{{ $key }}" name="nav_labels[{{ $key }}]" class="form-control form-control-sm mb-2" maxlength="60" required value="{{ old('nav_labels.'.$key, $settings->nav_labels[$key] ?? '') }}">
                                    <label class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" name="nav_visible[{{ $key }}]" value="1" @checked(old('nav_visible.'.$key, $settings->nav_visible[$key] ?? true))>
                                        <span class="form-check-label small">Tampilkan menu</span>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3"><h5 class="mb-0"><i class="bi bi-toggles me-2 text-success"></i>Tombol Aksi Navbar</h5></div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach([
                            'lang_visible' => 'Tombol pemilih bahasa',
                            'cart_visible' => 'Tombol keranjang',
                            'login_visible' => 'Tombol login',
                            'pmb_visible' => 'Tombol PMB',
                        ] as $field => $label)
                            <div class="col-sm-6">
                                <label class="form-check form-switch border rounded-3 p-3 ps-5">
                                    <input class="form-check-input" type="checkbox" name="{{ $field }}" value="1" @checked(old($field, $settings->$field ?? false))>
                                    <span class="form-check-label fw-semibold">{{ $label }}</span>
                                </label>
                            </div>
                        @endforeach
                        <div class="col-md-6">
                            <label for="login_label" class="form-label">Teks tombol login</label>
                            <input id="login_label" name="login_label" class="form-control" maxlength="40" required value="{{ old('login_label', $settings->login_label) }}">
                        </div>
                        <div class="col-md-6">
                            <label for="pmb_label" class="form-label">Teks tombol PMB</label>
                            <input id="pmb_label" name="pmb_label" class="form-control" maxlength="40" required value="{{ old('pmb_label', $settings->pmb_label) }}">
                        </div>
                        <div class="col-12">
                            <label for="pmb_url" class="form-label">Tautan tombol PMB</label>
                            <input id="pmb_url" name="pmb_url" class="form-control" maxlength="255" required value="{{ old('pmb_url', $settings->pmb_url) }}">
                            <div class="form-text">Masukkan URL lengkap atau path website, misalnya <code>/brosur-pmb</code>.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end mt-4 mb-4">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Simpan Pengaturan Navbar</button>
    </div>
</form>
@endsection
