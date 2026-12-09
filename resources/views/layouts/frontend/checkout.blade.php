@extends('layouts.frontend.template')

@section('title', 'Checkout Pesanan — Penerbit Yapista Ibnu Sina')

@section('content')
<style>
  .yp-ship-option {
    border: 1.5px solid #e2e8f0;
    border-radius: 14px;
    padding: 14px 16px;
    cursor: pointer;
    transition: all 0.2s ease;
    background: #ffffff;
  }
  .yp-ship-option:hover {
    border-color: #86efac;
    background: #f0fdf4;
  }
  .yp-ship-option.is-selected {
    border-color: #046B26;
    background: #f0fdf4;
    box-shadow: 0 0 0 3px rgba(4, 107, 38, 0.12);
  }
</style>

<section class="py-5" style="background: #f8fafc;">
  <div class="container">
    @include('layouts.frontend.components.ecommerce-stepper', ['step' => 2])

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
      <div>
        <h1 class="fw-bold h3 mb-1"><i class="bi bi-bag-check text-success me-2"></i>Checkout Pesanan</h1>
        <p class="text-muted small mb-0">Lengkapi data pemesan &amp; pengiriman, lalu selesaikan transfer serta konfirmasi via WhatsApp Admin.</p>
      </div>
      <a href="{{ route('homepage.cart') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Keranjang
      </a>
    </div>

    @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger alert-dismissible fade show">
        <strong>Mohon lengkapi data berikut:</strong>
        <ul class="mb-0 mt-1">
          @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    <form action="{{ route('homepage.checkout.store') }}" method="POST" id="checkoutForm">
      @csrf
      <div class="row g-4">
        <div class="col-lg-7">
          {{-- 1. Data Pembeli --}}
          <div class="bg-white rounded-4 border shadow-sm p-4 mb-4">
            <h5 class="fw-bold mb-3"><span class="badge bg-success rounded-pill me-2">1</span>Data Pembeli</h5>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="nama_pembeli" class="form-control" value="{{ old('nama_pembeli', auth()->user()?->name) }}" placeholder="Nama penerima / pemesan" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Nomor WhatsApp Aktif <span class="text-danger">*</span></label>
                <input type="tel" name="no_wa" class="form-control" value="{{ old('no_wa') }}" placeholder="Contoh: 081234567890" pattern="[0-9+\-\s()]{9,22}" required>
                <div class="form-text">Digunakan untuk konfirmasi pembayaran &amp; pengiriman resi.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Email (untuk Invoice &amp; Notifikasi)</label>
                <input type="email" name="email_pembeli" class="form-control" value="{{ old('email_pembeli', auth()->user()?->email) }}" placeholder="nama@email.com">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Instansi / Prodi / NIM <span class="text-muted fw-normal">(Opsional)</span></label>
                <input type="text" name="instansi" class="form-control" value="{{ old('instansi') }}" placeholder="Contoh: Prodi Teknik Informatika / Perpustakaan">
                <div class="form-text">Tercantum di Invoice/Kwitansi resmi (berguna untuk SPJ).</div>
              </div>
            </div>
          </div>

          {{-- 2. Metode Pengiriman --}}
          @if($hasPhysical)
          <div class="bg-white rounded-4 border shadow-sm p-4 mb-4">
            <h5 class="fw-bold mb-3">
              <span class="badge bg-success rounded-pill me-2">2</span>Metode Pengiriman
              <span class="badge bg-light text-dark border fw-normal ms-1 small">Buku Cetak • {{ number_format($totalWeight / 1000, 2) }} kg</span>
            </h5>
            <div class="d-grid gap-2 mb-3">
              <label class="yp-ship-option d-flex justify-content-between align-items-center" id="optAmbil">
                <div class="form-check mb-0">
                  <input class="form-check-input" type="radio" name="metode_pengiriman" value="ambil_kantor" {{ old('metode_pengiriman', 'ambil_kantor') === 'ambil_kantor' ? 'checked' : '' }} onchange="updateShippingUI()">
                  <span class="fw-semibold">{{ $storeSetting->pickup_label }}</span>
                  <small class="text-muted d-block">{{ $storeSetting->pickup_address }}</small>
                </div>
                <span class="badge bg-success px-3 py-2">Gratis</span>
              </label>

              <label class="yp-ship-option d-flex justify-content-between align-items-center" id="optKurir">
                <div class="form-check mb-0">
                  <input class="form-check-input" type="radio" name="metode_pengiriman" value="kurir_batam" {{ old('metode_pengiriman') === 'kurir_batam' ? 'checked' : '' }} onchange="updateShippingUI()">
                  <span class="fw-semibold">{{ $storeSetting->local_courier_name }}</span>
                  <small class="text-muted d-block">Pengantaran langsung area Kota Batam</small>
                </div>
                <span class="fw-bold text-success text-nowrap">Rp {{ number_format($storeSetting->local_courier_fee, 0, ',', '.') }}</span>
              </label>

              <label class="yp-ship-option d-flex justify-content-between align-items-center" id="optEkspedisi">
                <div class="form-check mb-0">
                  <input class="form-check-input" type="radio" name="metode_pengiriman" value="ekspedisi" {{ old('metode_pengiriman') === 'ekspedisi' ? 'checked' : '' }} onchange="updateShippingUI()">
                  <span class="fw-semibold">Ekspedisi Nasional (JNE / J&amp;T / Pos / SiCepat)</span>
                  <small class="text-muted d-block">Pengiriman ke seluruh Indonesia — ongkir dikonfirmasi admin via WA</small>
                </div>
                <span class="badge bg-secondary px-2 py-2">Konfirmasi WA</span>
              </label>
            </div>

            <div id="addressFields" class="pt-2 border-top" style="display: none;">
              <div class="row g-3">
                <div class="col-12">
                  <label class="form-label fw-semibold">Alamat Lengkap Pengiriman <span class="text-danger">*</span></label>
                  <textarea name="alamat_pengiriman" id="inputAlamat" class="form-control" rows="2" placeholder="Nama jalan, nomor rumah/gedung, RT/RW, kelurahan, kecamatan...">{{ old('alamat_pengiriman') }}</textarea>
                </div>
                <div class="col-md-5" id="kotaField">
                  <label class="form-label fw-semibold">Kota / Kabupaten <span class="text-danger" id="kotaReq">*</span></label>
                  <input type="text" name="kota" id="inputKota" class="form-control" value="{{ old('kota') }}" placeholder="Contoh: Pekanbaru / Jakarta Selatan">
                </div>
                <div class="col-md-4" id="provinsiField">
                  <label class="form-label fw-semibold">Provinsi <span class="text-danger" id="provReq">*</span></label>
                  <input type="text" name="provinsi" id="inputProvinsi" class="form-control" value="{{ old('provinsi') }}" placeholder="Contoh: Kepulauan Riau">
                </div>
                <div class="col-md-3" id="kodePosField">
                  <label class="form-label fw-semibold">Kode Pos</label>
                  <input type="text" name="kode_pos" class="form-control" value="{{ old('kode_pos') }}" placeholder="29432">
                </div>
                <div class="col-md-6" id="kurirField">
                  <label class="form-label fw-semibold">Pilihan Kurir Ekspedisi</label>
                  <select name="kurir_ekspedisi" class="form-select">
                    <option value="JNE" {{ old('kurir_ekspedisi') === 'JNE' ? 'selected' : '' }}>JNE Regular / YES</option>
                    <option value="J&T Express" {{ old('kurir_ekspedisi') === 'J&T Express' ? 'selected' : '' }}>J&amp;T Express</option>
                    <option value="Pos Indonesia" {{ old('kurir_ekspedisi') === 'Pos Indonesia' ? 'selected' : '' }}>Pos Indonesia</option>
                    <option value="SiCepat" {{ old('kurir_ekspedisi') === 'SiCepat' ? 'selected' : '' }}>SiCepat Express</option>
                  </select>
                </div>
              </div>
            </div>
          </div>
          @endif

          {{-- 3. Catatan Tambahan --}}
          <div class="bg-white rounded-4 border shadow-sm p-4">
            <h5 class="fw-bold mb-3"><span class="badge bg-success rounded-pill me-2">{{ $hasPhysical ? '3' : '2' }}</span>Catatan Tambahan <span class="text-muted fw-normal small">(Opsional)</span></h5>
            <textarea name="catatan" class="form-control" rows="2" placeholder="Contoh: Minta kwitansi bermaterai / kirim jam kerja 08.00–16.00...">{{ old('catatan') }}</textarea>
          </div>
        </div>

        {{-- Sisi Kanan: Ringkasan Pesanan + Preview Metode Pembayaran --}}
        <div class="col-lg-5">
          <div class="bg-white rounded-4 border shadow-sm p-4 sticky-top" style="top: 90px;">
            <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
            <div class="mb-3">
              @foreach($cartItems as $item)
              <div class="d-flex align-items-center gap-3 py-2 border-bottom small">
                <img src="{{ $item['book']->cover_url }}" alt="{{ $item['book']->judul }}" class="rounded border flex-shrink-0" style="width: 46px; height: 62px; object-fit: cover;">
                <div class="flex-grow-1">
                  <div class="fw-semibold text-dark lh-sm">{{ $item['book']->judul }}</div>
                  <div class="mt-1">
                    @if($item['format'] === 'ebook')
                      <span class="badge bg-primary-subtle text-primary" style="font-size: 0.7rem;">E-Book PDF</span>
                    @else
                      <span class="badge bg-success-subtle text-success" style="font-size: 0.7rem;">Buku Cetak</span>
                    @endif
                    <span class="text-muted ms-1">× {{ $item['qty'] }}</span>
                  </div>
                </div>
                <div class="fw-semibold text-nowrap">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</div>
              </div>
              @endforeach
            </div>

            @php $ppnAmount = $storeSetting->calculatePpn((int) $subtotal); @endphp
            <div class="d-flex justify-content-between mb-2 small">
              <span class="text-muted">Subtotal</span>
              <span class="fw-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            @if($storeSetting->ppn_is_active && $ppnAmount > 0)
            <div class="d-flex justify-content-between mb-2 small">
              <span class="text-muted">PPN ({{ $storeSetting->ppn_rate_label }}%)</span>
              <span class="fw-semibold">Rp {{ number_format($ppnAmount, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="d-flex justify-content-between mb-3 pb-3 border-bottom small">
              <span class="text-muted">Ongkos Kirim</span>
              <span class="fw-semibold" id="ongkirLabel">{{ $hasPhysical ? 'Rp 0' : 'Gratis (E-Book)' }}</span>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="fw-bold">Total Pembayaran</span>
              <span class="fw-bold fs-4 text-success" id="totalLabel">Rp {{ number_format($subtotal + $ppnAmount, 0, ',', '.') }}</span>
            </div>

            <div id="ekspedisiNotice" class="alert alert-warning small py-2 px-3 mb-3" style="display: none;">
              <i class="bi bi-exclamation-triangle-fill me-1"></i>
              <strong>Total sementara</strong> (belum termasuk ongkir ekspedisi). Mohon tunggu konfirmasi total akhir dari Admin via WA sebelum transfer.
            </div>

            {{-- Preview Metode Pembayaran Resmi --}}
            <div class="p-3 bg-light rounded-3 border mb-3 small">
              <div class="fw-bold text-dark mb-1"><i class="bi bi-bank2 text-success me-1"></i> Metode Pembayaran Resmi</div>
              <div class="text-muted">
                Transfer Bank <strong>{{ $storeSetting->bank_name }}</strong>
                @if($storeSetting->bank_2_name) / <strong>{{ $storeSetting->bank_2_name }}</strong>@endif
                @if($storeSetting->qris_url) / <strong>QRIS</strong>@endif
                a.n. <strong>{{ $storeSetting->bank_account_name }}</strong>.
              </div>
              <div class="text-muted mt-1">
                <i class="bi bi-clock me-1"></i> Nomor rekening lengkap, tombol WA otomatis &amp; batas bayar <strong>{{ $storeSetting->payment_deadline_hours }} jam</strong> tampil di halaman berikutnya.
              </div>
            </div>

            <button type="submit" class="btn btn-success w-100 py-3 fw-bold fs-6 rounded-pill shadow-sm">
              <i class="bi bi-check2-circle me-1"></i> Buat Pesanan Sekarang
            </button>

            @if(!empty($storeSetting->wholesale_note))
            <div class="text-center mt-3 small text-muted">
              Pesan &ge;{{ $storeSetting->wholesale_min_qty }} eks untuk kelas/prodi?
              <a href="{{ $wholesaleWaUrl }}" target="_blank" rel="noopener" class="text-success fw-semibold text-decoration-none">Hubungi Admin WA</a>
            </div>
            @endif
          </div>
        </div>
      </div>
    </form>
  </div>
</section>

<script>
const baseSubtotal = {{ (int) $subtotal }};
const basePpn = {{ (int) $storeSetting->calculatePpn((int) $subtotal) }};
const localCourierFee = {{ (int) $storeSetting->local_courier_fee }};
function formatRp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }
function updateShippingUI() {
  const sel = document.querySelector('input[name="metode_pengiriman"]:checked');
  const addr = document.getElementById('addressFields');
  const kurir = document.getElementById('kurirField');
  const kotaField = document.getElementById('kotaField');
  const provField = document.getElementById('provinsiField');
  const inputAlamat = document.getElementById('inputAlamat');
  const inputKota = document.getElementById('inputKota');
  const inputProv = document.getElementById('inputProvinsi');
  const ongkirEl = document.getElementById('ongkirLabel');
  const totalEl = document.getElementById('totalLabel');
  const ekspNotice = document.getElementById('ekspedisiNotice');

  document.querySelectorAll('.yp-ship-option').forEach(el => el.classList.remove('is-selected'));
  if (!sel) return;
  sel.closest('.yp-ship-option')?.classList.add('is-selected');

  if (sel.value === 'ambil_kantor') {
    if (addr) addr.style.display = 'none';
    if (inputAlamat) inputAlamat.required = false;
    if (inputKota) inputKota.required = false;
    if (inputProv) inputProv.required = false;
    if (ekspNotice) ekspNotice.style.display = 'none';
    ongkirEl.textContent = 'Rp 0 (Ambil di Kantor)';
    totalEl.textContent = formatRp(baseSubtotal + basePpn);
  } else if (sel.value === 'kurir_batam') {
    if (addr) addr.style.display = 'block';
    if (kurir) kurir.style.display = 'none';
    if (kotaField) kotaField.style.display = 'none';
    if (provField) provField.style.display = 'none';
    if (inputAlamat) inputAlamat.required = true;
    if (inputKota) inputKota.required = false;
    if (inputProv) inputProv.required = false;
    if (ekspNotice) ekspNotice.style.display = 'none';
    ongkirEl.textContent = formatRp(localCourierFee);
    totalEl.textContent = formatRp(baseSubtotal + basePpn + localCourierFee);
  } else {
    if (addr) addr.style.display = 'block';
    if (kurir) kurir.style.display = 'block';
    if (kotaField) kotaField.style.display = 'block';
    if (provField) provField.style.display = 'block';
    if (inputAlamat) inputAlamat.required = true;
    if (inputKota) inputKota.required = true;
    if (inputProv) inputProv.required = true;
    if (ekspNotice) ekspNotice.style.display = 'block';
    ongkirEl.textContent = 'Konfirmasi via WA';
    totalEl.textContent = formatRp(baseSubtotal + basePpn) + ' + Ongkir';
  }
}
document.addEventListener('DOMContentLoaded', updateShippingUI);
</script>
@endsection
