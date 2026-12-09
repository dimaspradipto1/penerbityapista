@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Pengaturan Toko &amp; Pembayaran</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item">Buku</li>
            <li class="breadcrumb-item active">Pengaturan Toko</li>
        </ol>
    </nav>
</div>

<section class="section">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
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

    <form action="{{ route('store-setting.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            {{-- Kolom Kiri: Rekening Bank & QRIS --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h5 class="card-title pt-0 mb-3"><i class="bi bi-bank2 text-success me-2"></i>Rekening Pembayaran Resmi</h5>
                        <p class="text-muted small mb-3">Informasi rekening ini akan ditampilkan pada halaman Checkout, Ringkasan Pesanan, dan Invoice Resmi.</p>

                        <div class="p-3 bg-light rounded-3 mb-3">
                            <div class="fw-bold text-success small mb-2">REKENING UTAMA (WAJIB)</div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nama Bank <span class="text-danger">*</span></label>
                                    <input type="text" name="bank_name" class="form-control" value="{{ old('bank_name', $setting->bank_name) }}" placeholder="Contoh: Bank Syariah Indonesia (BSI)" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nomor Rekening <span class="text-danger">*</span></label>
                                    <input type="text" name="bank_account_number" class="form-control" value="{{ old('bank_account_number', $setting->bank_account_number) }}" placeholder="Contoh: 7123456789" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Atas Nama Pemilik Rekening <span class="text-danger">*</span></label>
                                    <input type="text" name="bank_account_name" class="form-control" value="{{ old('bank_account_name', $setting->bank_account_name) }}" placeholder="Contoh: Yayasan Pendidikan Ibnu Sina Batam" required>
                                </div>
                            </div>
                        </div>

                        <div class="p-3 border rounded-3 mb-3">
                            <div class="fw-bold text-muted small mb-2">REKENING ALTERNATIF / KEDUA (OPSIONAL)</div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nama Bank 2</label>
                                    <input type="text" name="bank_2_name" class="form-control" value="{{ old('bank_2_name', $setting->bank_2_name) }}" placeholder="Contoh: Bank Mandiri / BRI">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nomor Rekening 2</label>
                                    <input type="text" name="bank_2_account_number" class="form-control" value="{{ old('bank_2_account_number', $setting->bank_2_account_number) }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Atas Nama Pemilik Rekening 2</label>
                                    <input type="text" name="bank_2_account_name" class="form-control" value="{{ old('bank_2_account_name', $setting->bank_2_account_name) }}">
                                </div>
                            </div>
                        </div>

                        <div class="p-3 border rounded-3">
                            <label class="form-label fw-semibold"><i class="bi bi-qr-code-scan text-success me-1"></i> Gambar QRIS Resmi (Opsional)</label>
                            <input type="file" name="qris_image" class="form-control" accept="image/*">
                            <div class="form-text">Format JPG/PNG/WEBP maksimal 4 MB. Jika diunggah, pembeli dapat langsung scan QRIS pada halaman pembayaran.</div>

                            @if($setting->qris_url)
                                <div class="mt-3 d-flex align-items-center gap-3 p-2 bg-light rounded-3">
                                    <img src="{{ $setting->qris_url }}" alt="QRIS" class="rounded border" style="height: 92px; width: auto;">
                                    <div>
                                        <div class="small fw-semibold text-success mb-1"><i class="bi bi-check-circle-fill me-1"></i> QRIS Aktif</div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remove_qris" value="1" id="removeQris">
                                            <label class="form-check-label small text-danger" for="removeQris">Hapus gambar QRIS saat disimpan</label>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Card Notifikasi Pesanan Otomatis (WA Gateway & Email Admin) --}}
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h5 class="card-title pt-0 mb-2"><i class="bi bi-bell-fill text-success me-2"></i>Notifikasi Pesanan Otomatis (WA Admin &amp; Email)</h5>
                        <p class="text-muted small mb-3">Setiap ada pesanan baru atau bukti transfer diunggah, sistem otomatis mengirim pemberitahuan ke Admin.</p>

                        <div class="p-3 bg-light rounded-3 border mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-bold mb-0 text-success" for="waGatewayEnabled">
                                    <i class="bi bi-whatsapp me-1"></i> WhatsApp Gateway Otomatis (Fonnte / API)
                                </label>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch" id="waGatewayEnabled" name="wa_gateway_enabled" value="1" {{ old('wa_gateway_enabled', $setting->wa_gateway_enabled) ? 'checked' : '' }}>
                                    <label class="form-check-label small fw-semibold" for="waGatewayEnabled">Aktif</label>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1">Endpoint URL Gateway</label>
                                    <input type="url" name="wa_gateway_url" class="form-control form-control-sm" value="{{ old('wa_gateway_url', $setting->wa_gateway_url ?: 'https://api.fonnte.com/send') }}" placeholder="https://api.fonnte.com/send">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1">API Token</label>
                                    <input type="text" name="wa_gateway_token" class="form-control form-control-sm" value="{{ old('wa_gateway_token', $setting->wa_gateway_token) }}" placeholder="Tempel Token dari Fonnte / WA Gateway">
                                </div>
                            </div>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="notifyBuyerWa" name="notify_buyer_wa" value="1" {{ old('notify_buyer_wa', $setting->notify_buyer_wa) ? 'checked' : '' }}>
                                <label class="form-check-label small" for="notifyBuyerWa">Kirim juga rincian pesanan &amp; nomor rekening ke WhatsApp Pembeli secara otomatis</label>
                            </div>
                            <div class="form-text mt-1">
                                Daftar gratis/murah di <a href="https://fonnte.com" target="_blank" rel="noopener">fonnte.com</a> → scan QR WhatsApp → salin Token ke kolom di atas.
                            </div>
                        </div>

                        <div class="p-3 border rounded-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-bold mb-0" for="notifyEmailEnabled">
                                    <i class="bi bi-envelope-check text-success me-1"></i> Notifikasi Email ke Admin
                                </label>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch" id="notifyEmailEnabled" name="notify_email_enabled" value="1" {{ old('notify_email_enabled', $setting->notify_email_enabled ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label small fw-semibold" for="notifyEmailEnabled">Aktif</label>
                                </div>
                            </div>
                            <input type="email" name="admin_email" class="form-control form-control-sm" value="{{ old('admin_email', $setting->admin_email) }}" placeholder="Kosongkan untuk pakai email resmi dari menu Kontak">
                            <div class="form-text">Gratis menggunakan SMTP server cPanel.</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Pengiriman, WA & Ketentuan Toko --}}
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h5 class="card-title pt-0 mb-3"><i class="bi bi-truck text-success me-2"></i>Pengiriman &amp; Kontak Toko</h5>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Toko / Penerbit <span class="text-danger">*</span></label>
                            <input type="text" name="store_name" class="form-control" value="{{ old('store_name', $setting->store_name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nomor WhatsApp Admin Toko</label>
                            <input type="text" name="wa_admin" class="form-control" value="{{ old('wa_admin', $setting->wa_admin) }}" placeholder="Kosongkan untuk pakai WA Admin global (628...)">
                            <div class="form-text">Gunakan format 628xxx atau 08xxx. Jika kosong, otomatis mengambil dari Pengaturan WA Admin utama.</div>
                        </div>

                        <hr class="my-3">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Label Ambil di Kantor <span class="text-danger">*</span></label>
                            <input type="text" name="pickup_label" class="form-control" value="{{ old('pickup_label', $setting->pickup_label) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat Kantor Pengambilan <span class="text-danger">*</span></label>
                            <input type="text" name="pickup_address" class="form-control" value="{{ old('pickup_address', $setting->pickup_address) }}" required>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-7">
                                <label class="form-label fw-semibold">Nama Kurir Lokal <span class="text-danger">*</span></label>
                                <input type="text" name="local_courier_name" class="form-control" value="{{ old('local_courier_name', $setting->local_courier_name) }}" required>
                            </div>
                            <div class="col-5">
                                <label class="form-label fw-semibold">Tarif (Rp) <span class="text-danger">*</span></label>
                                <input type="number" name="local_courier_fee" class="form-control" min="0" value="{{ old('local_courier_fee', $setting->local_courier_fee) }}" required>
                            </div>
                        </div>

                        <hr class="my-3">

                        <div class="p-3 bg-light rounded-3 border mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-bold mb-0 text-success" for="ppnIsActive">
                                    <i class="bi bi-percent me-1"></i> PPN (Pajak Pertambahan Nilai)
                                </label>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch" id="ppnIsActive" name="ppn_is_active" value="1" {{ old('ppn_is_active', $setting->ppn_is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label small fw-semibold" for="ppnIsActive">Aktif</label>
                                </div>
                            </div>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">Tarif PPN</span>
                                <input type="number" name="ppn_rate" class="form-control" step="0.01" min="0" max="100" value="{{ old('ppn_rate', $setting->ppn_rate) }}" required>
                                <span class="input-group-text">%</span>
                            </div>
                            <div class="form-text">Jika diaktifkan, PPN otomatis dihitung pada halaman Checkout, Ringkasan Pesanan, WhatsApp, dan Invoice Resmi.</div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">Batas Bayar (Jam) <span class="text-danger">*</span></label>
                                <input type="number" name="payment_deadline_hours" class="form-control" min="1" max="168" value="{{ old('payment_deadline_hours', $setting->payment_deadline_hours) }}" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Min. Grosir (Eks) <span class="text-danger">*</span></label>
                                <input type="number" name="wholesale_min_qty" class="form-control" min="2" max="1000" value="{{ old('wholesale_min_qty', $setting->wholesale_min_qty) }}" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Catatan Pemesanan Kolektif / Grosir</label>
                            <textarea name="wholesale_note" class="form-control" rows="2">{{ old('wholesale_note', $setting->wholesale_note) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100 fw-bold py-2">
                            <i class="bi bi-save2 me-1"></i> Simpan Pengaturan Toko
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    @if($setting->wa_gateway_enabled && !empty($setting->wa_gateway_token))
    <div class="mt-3 text-end">
        <form action="{{ route('store-setting.test-wa') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold">
                <i class="bi bi-send-check me-1"></i> Kirim Pesan Tes ke WA Admin
            </button>
        </form>
    </div>
    @endif
</section>
@endsection
