@extends('layouts.frontend.template')

@section('title', 'Checkout Pesanan — Penerbit Yapista Ibnu Sina')

@section('content')
<section class="py-5" style="background: #f8fafc;">
  <div class="container">
    <div class="mb-4">
      <h1 class="fw-bold h3 mb-1"><i class="bi bi-bag-check text-success me-2"></i>Checkout Pesanan</h1>
      <p class="text-muted small mb-0">Lengkapi data pemesan di bawah ini, lalu konfirmasi pembayaran langsung via WhatsApp Admin.</p>
    </div>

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

    <form action="{{ route('homepage.checkout.store') }}" method="POST">
      @csrf
      <div class="row g-4">
        <div class="col-lg-7">
          <div class="bg-white rounded-4 border shadow-sm p-4 mb-4">
            <h5 class="fw-bold mb-3">1. Data Pembeli</h5>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="nama_pembeli" class="form-control" value="{{ old('nama_pembeli', auth()->user()?->name) }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Nomor WhatsApp <span class="text-danger">*</span></label>
                <input type="text" name="no_wa" class="form-control" value="{{ old('no_wa') }}" placeholder="Contoh: 081234567890" required>
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold">Email (untuk invoice &amp; notifikasi)</label>
                <input type="email" name="email_pembeli" class="form-control" value="{{ old('email_pembeli', auth()->user()?->email) }}" placeholder="nama@email.com">
              </div>
            </div>
          </div>

          @if($hasPhysical)
          <div class="bg-white rounded-4 border shadow-sm p-4 mb-4">
            <h5 class="fw-bold mb-3">2. Metode Pengiriman (Buku Cetak • {{ number_format($totalWeight / 1000, 2) }} kg)</h5>
            <div class="d-grid gap-2 mb-3">
              <label class="border rounded-3 p-3 d-flex justify-content-between align-items-center cursor-pointer">
                <div class="form-check mb-0">
                  <input class="form-check-input" type="radio" name="metode_pengiriman" value="ambil_kantor" {{ old('metode_pengiriman', 'ambil_kantor') === 'ambil_kantor' ? 'checked' : '' }} onchange="updateShippingUI()">
                  <span class="fw-semibold">Ambil di Kantor Penerbit (Kampus UIS Batam)</span>
                  <small class="text-muted d-block">Jl. Teuku Umar, Lubuk Baja, Kota Batam</small>
                </div>
                <span class="badge bg-success">Gratis</span>
              </label>

              <label class="border rounded-3 p-3 d-flex justify-content-between align-items-center cursor-pointer">
                <div class="form-check mb-0">
                  <input class="form-check-input" type="radio" name="metode_pengiriman" value="kurir_batam" {{ old('metode_pengiriman') === 'kurir_batam' ? 'checked' : '' }} onchange="updateShippingUI()">
                  <span class="fw-semibold">Kurir Lokal Batam</span>
                  <small class="text-muted d-block">Pengantaran langsung area Kota Batam</small>
                </div>
                <span class="fw-bold text-success">Rp 15.000</span>
              </label>

              <label class="border rounded-3 p-3 d-flex justify-content-between align-items-center cursor-pointer">
                <div class="form-check mb-0">
                  <input class="form-check-input" type="radio" name="metode_pengiriman" value="ekspedisi" {{ old('metode_pengiriman') === 'ekspedisi' ? 'checked' : '' }} onchange="updateShippingUI()">
                  <span class="fw-semibold">Ekspedisi Nasional (JNE / J&amp;T / Pos / SiCepat)</span>
                  <small class="text-muted d-block">Ongkir dihitung &amp; dikonfirmasi admin via WA</small>
                </div>
                <span class="badge bg-secondary">Konfirmasi WA</span>
              </label>
            </div>

            <div id="addressFields" style="display: none;">
              <div class="row g-3">
                <div class="col-12">
                  <label class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                  <textarea name="alamat_pengiriman" class="form-control" rows="2" placeholder="Nama jalan, nomor rumah/kampus, kelurahan, kecamatan...">{{ old('alamat_pengiriman') }}</textarea>
                </div>
                <div class="col-md-5" id="kotaField">
                  <label class="form-label fw-semibold">Kota / Kabupaten</label>
                  <input type="text" name="kota" class="form-control" value="{{ old('kota') }}" placeholder="Contoh: Pekanbaru / Jakarta">
                </div>
                <div class="col-md-3" id="kodePosField">
                  <label class="form-label fw-semibold">Kode Pos</label>
                  <input type="text" name="kode_pos" class="form-control" value="{{ old('kode_pos') }}">
                </div>
                <div class="col-md-4" id="kurirField">
                  <label class="form-label fw-semibold">Pilihan Ekspedisi</label>
                  <select name="kurir_ekspedisi" class="form-select">
                    <option value="JNE">JNE</option>
                    <option value="J&T Express">J&amp;T Express</option>
                    <option value="Pos Indonesia">Pos Indonesia</option>
                    <option value="SiCepat">SiCepat</option>
                  </select>
                </div>
              </div>
            </div>
          </div>
          @endif

          <div class="bg-white rounded-4 border shadow-sm p-4">
            <h5 class="fw-bold mb-3">{{ $hasPhysical ? '3.' : '2.' }} Catatan Tambahan (Opsional)</h5>
            <textarea name="catatan" class="form-control" rows="2" placeholder="Contoh: Minta nota/invoice atas nama prodi atau catatan pengiriman...">{{ old('catatan') }}</textarea>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="bg-white rounded-4 border shadow-sm p-4 sticky-top" style="top: 90px;">
            <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
            <div class="mb-3">
              @foreach($cartItems as $item)
              <div class="d-flex justify-content-between align-items-start gap-2 py-2 border-bottom small">
                <div>
                  <div class="fw-semibold text-dark">{{ $item['book']->judul }}</div>
                  <div class="text-muted">{{ $item['format'] === 'ebook' ? 'E-Book (PDF)' : 'Buku Cetak' }} × {{ $item['qty'] }}</div>
                </div>
                <div class="fw-semibold text-nowrap">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</div>
              </div>
              @endforeach
            </div>

            <div class="d-flex justify-content-between mb-2 small">
              <span class="text-muted">Subtotal</span>
              <span class="fw-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-3 pb-3 border-bottom small">
              <span class="text-muted">Ongkos Kirim</span>
              <span class="fw-semibold" id="ongkirLabel">{{ $hasPhysical ? 'Rp 0' : 'Gratis (E-Book)' }}</span>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-4">
              <span class="fw-bold">Total Pembayaran</span>
              <span class="fw-bold fs-4 text-success" id="totalLabel">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>

            <div class="alert alert-success small mb-3">
              <i class="bi bi-whatsapp me-1"></i> <strong>Pembayaran Manual via WA:</strong> Setelah klik Buat Pesanan, Anda akan diarahkan ke ringkasan pesanan beserta tombol konfirmasi WhatsApp &amp; upload bukti transfer.
            </div>

            <button type="submit" class="btn btn-success w-100 py-3 fw-bold fs-6">
              <i class="bi bi-check2-circle me-1"></i> Buat Pesanan Sekarang
            </button>
          </div>
        </div>
      </div>
    </form>
  </div>
</section>

<script>
const baseSubtotal = {{ (int) $subtotal }};
function formatRp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }
function updateShippingUI() {
  const sel = document.querySelector('input[name="metode_pengiriman"]:checked');
  const addr = document.getElementById('addressFields');
  const kurir = document.getElementById('kurirField');
  const ongkirEl = document.getElementById('ongkirLabel');
  const totalEl = document.getElementById('totalLabel');
  if (!sel) return;

  if (sel.value === 'ambil_kantor') {
    if (addr) addr.style.display = 'none';
    ongkirEl.textContent = 'Rp 0 (Ambil di Kantor)';
    totalEl.textContent = formatRp(baseSubtotal);
  } else if (sel.value === 'kurir_batam') {
    if (addr) addr.style.display = 'block';
    if (kurir) kurir.style.display = 'none';
    ongkirEl.textContent = 'Rp 15.000';
    totalEl.textContent = formatRp(baseSubtotal + 15000);
  } else {
    if (addr) addr.style.display = 'block';
    if (kurir) kurir.style.display = 'block';
    ongkirEl.textContent = 'Konfirmasi via WA';
    totalEl.textContent = formatRp(baseSubtotal) + ' + Ongkir';
  }
}
document.addEventListener('DOMContentLoaded', updateShippingUI);
</script>
@endsection
