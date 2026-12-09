@extends('layouts.frontend.template')

@section('title', 'Pesanan ' . $order->order_code . ' — Penerbit Yapista Ibnu Sina')

@section('content')
@php
  $st = $order->status_info;
  $statusSteps = [
    'menunggu_pembayaran' => 1,
    'menunggu_verifikasi' => 2,
    'diproses' => 3,
    'dikirim' => 4,
    'selesai' => 5,
  ];
  $currentStepNum = $statusSteps[$order->status] ?? 0;
@endphp

<section class="py-5" style="background: #f8fafc;">
  <div class="container" style="max-width: 960px;">
    @include('layouts.frontend.components.ecommerce-stepper', ['step' => 3])

    @if(session('just_created_order'))
      <div class="alert alert-success border-2 border-success shadow-sm rounded-4 p-4 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
          <div class="fw-bold fs-5 text-success mb-1"><i class="bi bi-check-circle-fill me-1"></i> Pesanan Berhasil Dibuat!</div>
          <div class="small text-dark">Klik tombol di samping untuk langsung mengirim rincian pesanan Anda ke <strong>WhatsApp Admin</strong> agar segera diproses.</div>
        </div>
        <a href="{{ $waCheckoutUrl }}" target="_blank" rel="noopener" class="btn btn-success btn-lg fw-bold rounded-pill px-4 shadow-sm">
          <i class="bi bi-whatsapp me-1"></i> Kirim ke WA Admin Sekarang
        </a>
      </div>
    @elseif(session('success'))
      <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
      {{-- Header Kode Pesanan & Tombol Aksi Utama --}}
      <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom pb-4 mb-4">
        <div>
          <span class="badge bg-{{ $st['badge'] }} mb-2 px-3 py-2">{{ $st['label'] }}</span>
          <h1 class="h3 fw-bold mb-1">Kode Pesanan: {{ $order->order_code }}</h1>
          <div class="text-muted small">
            Dipesan pada {{ $order->created_at->format('d F Y, H:i') }} WIB • Simpan kode pesanan ini untuk cek status kapan saja.
          </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('homepage.pesanan.invoice', $order->order_code) }}" target="_blank" rel="noopener" class="btn btn-outline-success fw-semibold rounded-pill px-3">
            <i class="bi bi-printer me-1"></i> Cetak Invoice Resmi
          </a>
          <a href="{{ $waCheckoutUrl }}" target="_blank" rel="noopener" class="btn btn-success fw-bold rounded-pill px-4 shadow-sm">
            <i class="bi bi-whatsapp me-1"></i> Konfirmasi &amp; Bayar via WA
          </a>
        </div>
      </div>

      {{-- Batas Waktu Pembayaran --}}
      @if($order->status === 'menunggu_pembayaran' && $order->expired_at)
        <div class="alert {{ $order->is_expired ? 'alert-danger' : 'alert-warning' }} d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
          <div class="small">
            <i class="bi bi-clock-history me-1"></i>
            @if($order->is_expired)
              <strong>Batas waktu pembayaran telah lewat</strong> ({{ $order->expired_at->format('d F Y, H:i') }} WIB). Silakan konfirmasi Admin WA sebelum transfer agar stok dipastikan kembali.
            @else
              <strong>Batas Waktu Pembayaran:</strong> Selesaikan transfer sebelum <strong>{{ $order->expired_at->format('d F Y, H:i') }} WIB</strong> agar stok buku cetak tetap terjaga.
            @endif
          </div>
          @if(!$order->is_expired)
            <span class="badge bg-dark px-3 py-2" id="countdownBadge" data-deadline="{{ $order->expired_at->toIso8601String() }}">Menghitung...</span>
          @endif
        </div>
      @endif

      {{-- Timeline Status Pesanan --}}
      @if($order->status !== 'dibatalkan')
      <div class="row g-2 text-center mb-4">
        @foreach([
          1 => ['label' => 'Menunggu Bayar', 'icon' => 'bi-wallet2'],
          2 => ['label' => 'Verifikasi', 'icon' => 'bi-shield-check'],
          3 => ['label' => 'Diproses', 'icon' => 'bi-box-seam'],
          4 => ['label' => 'Dikirim', 'icon' => 'bi-truck'],
          5 => ['label' => 'Selesai', 'icon' => 'bi-check-circle-fill'],
        ] as $num => $stepInfo)
          @php $reached = $currentStepNum >= $num; @endphp
          <div class="col">
            <div class="p-2 rounded-3 border {{ $reached ? 'border-success bg-success-subtle text-success' : 'bg-light text-muted' }}">
              <i class="bi {{ $stepInfo['icon'] }} d-block fs-5 mb-1"></i>
              <div style="font-size: 0.72rem;" class="fw-bold">{{ $stepInfo['label'] }}</div>
            </div>
          </div>
        @endforeach
      </div>
      @endif

      {{-- Kartu Instruksi Pembayaran Resmi (Bank & QRIS) --}}
      @if(!$order->isPaidOrCompleted() && $order->status !== 'dibatalkan')
      <div class="p-4 rounded-4 border mb-4" style="background: #f0fdf4; border-color: #bbf7d0 !important;">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
          <h6 class="fw-bold text-success mb-0"><i class="bi bi-bank2 me-1"></i> Instruksi Transfer Pembayaran Resmi</h6>
          <span class="badge bg-success-subtle text-success border border-success-subtle">
            Cantumkan Berita Transfer: <strong>{{ $order->order_code }}</strong>
          </span>
        </div>

        @if($order->metode_pengiriman === 'ekspedisi' && (int) $order->ongkir === 0)
          <div class="alert alert-warning small py-2 mb-3">
            <i class="bi bi-info-circle-fill me-1"></i> Anda memilih <strong>Ekspedisi Nasional</strong>. Mohon klik tombol <strong>Konfirmasi &amp; Bayar via WA</strong> terlebih dahulu agar Admin menghitung ongkos kirim sebelum Anda melakukan transfer.
          </div>
        @endif

        <div class="row g-3 align-items-center">
          <div class="{{ $storeSetting->qris_url ? 'col-md-8' : 'col-12' }}">
            <div class="row g-3">
              <div class="{{ $storeSetting->bank_2_name ? 'col-md-6' : 'col-12' }}">
                <div class="bg-white p-3 rounded-3 border h-100">
                  <div class="small text-muted fw-semibold">{{ $storeSetting->bank_name }}</div>
                  <div class="d-flex align-items-center justify-content-between gap-2 my-1">
                    <span class="fw-bold fs-5 text-dark font-monospace">{{ $storeSetting->bank_account_number }}</span>
                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-2 py-0" onclick="copyText('{{ $storeSetting->bank_account_number }}', this)">
                      <i class="bi bi-clipboard"></i> Salin
                    </button>
                  </div>
                  <div class="small text-muted">a.n. <strong class="text-dark">{{ $storeSetting->bank_account_name }}</strong></div>
                </div>
              </div>

              @if($storeSetting->bank_2_name && $storeSetting->bank_2_account_number)
              <div class="col-md-6">
                <div class="bg-white p-3 rounded-3 border h-100">
                  <div class="small text-muted fw-semibold">{{ $storeSetting->bank_2_name }}</div>
                  <div class="d-flex align-items-center justify-content-between gap-2 my-1">
                    <span class="fw-bold fs-5 text-dark font-monospace">{{ $storeSetting->bank_2_account_number }}</span>
                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-2 py-0" onclick="copyText('{{ $storeSetting->bank_2_account_number }}', this)">
                      <i class="bi bi-clipboard"></i> Salin
                    </button>
                  </div>
                  <div class="small text-muted">a.n. <strong class="text-dark">{{ $storeSetting->bank_2_account_name ?: $storeSetting->bank_account_name }}</strong></div>
                </div>
              </div>
              @endif
            </div>
          </div>

          @if($storeSetting->qris_url)
          <div class="col-md-4 text-center">
            <div class="bg-white p-2 rounded-3 border d-inline-block">
              <a href="{{ $storeSetting->qris_url }}" target="_blank" rel="noopener">
                <img src="{{ $storeSetting->qris_url }}" alt="QRIS Pembayaran" style="max-height: 150px; width: auto;" class="rounded">
              </a>
              <div class="small fw-semibold text-success mt-1">Scan QRIS Resmi</div>
            </div>
          </div>
          @endif
        </div>
      </div>
      @endif

      {{-- Rincian Item --}}
      <div class="table-responsive mb-4">
        <table class="table align-middle">
          <thead class="table-light">
            <tr>
              <th>Buku</th>
              <th>Format</th>
              <th class="text-center">Qty</th>
              <th class="text-end">Subtotal</th>
              <th class="text-end">Akses</th>
            </tr>
          </thead>
          <tbody>
            @foreach($order->items as $item)
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  @if($item->book)
                    <img src="{{ $item->book->cover_url }}" alt="{{ $item->judul_buku }}" class="rounded border d-none d-sm-block" style="width: 38px; height: 52px; object-fit: cover;">
                  @endif
                  <span class="fw-semibold">{{ $item->judul_buku }}</span>
                </div>
              </td>
              <td>
                @if($item->format === 'ebook')
                  <span class="badge bg-primary-subtle text-primary">E-Book (PDF)</span>
                @else
                  <span class="badge bg-success-subtle text-success">Buku Cetak</span>
                @endif
              </td>
              <td class="text-center">{{ $item->qty }}</td>
              <td class="text-end fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
              <td class="text-end">
                @if($item->format === 'ebook')
                  @if($order->isPaidOrCompleted())
                    <a href="{{ route('homepage.pesanan.ebook', [$order->order_code, $item->id]) }}" class="btn btn-sm btn-primary rounded-pill px-3">
                      <i class="bi bi-download me-1"></i> Unduh E-Book
                    </a>
                  @else
                    <span class="small text-muted">Aktif setelah lunas</span>
                  @endif
                @else
                  <span class="small text-muted">Fisik</span>
                @endif
              </td>
            </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr>
              <td colspan="3" class="text-end text-muted">Subtotal</td>
              <td class="text-end fw-semibold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
              <td></td>
            </tr>
            @if($order->ppn_amount > 0)
            <tr>
              <td colspan="3" class="text-end text-muted">PPN ({{ $order->ppn_rate_label }}%)</td>
              <td class="text-end fw-semibold">Rp {{ number_format($order->ppn_amount, 0, ',', '.') }}</td>
              <td></td>
            </tr>
            @endif
            <tr>
              <td colspan="3" class="text-end text-muted">Ongkos Kirim</td>
              <td class="text-end fw-semibold">
                @if($order->metode_pengiriman === 'ekspedisi' && (int) $order->ongkir === 0)
                  <span class="text-warning-emphasis">Menunggu konfirmasi admin</span>
                @else
                  Rp {{ number_format($order->ongkir, 0, ',', '.') }}
                @endif
              </td>
              <td></td>
            </tr>
            <tr class="table-light">
              <td colspan="3" class="text-end fw-bold fs-6">Total Pembayaran</td>
              <td class="text-end fw-bold fs-5 text-success">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
              <td></td>
            </tr>
          </tfoot>
        </table>
      </div>

      {{-- Info Pengiriman & Upload Bukti Transfer --}}
      <div class="row g-4">
        <div class="col-md-6">
          <div class="p-3 bg-light rounded-3 h-100 small">
            <h6 class="fw-bold mb-2"><i class="bi bi-truck text-success me-1"></i> Info Pembeli &amp; Pengiriman</h6>
            <div><strong>Nama:</strong> {{ $order->nama_pembeli }}</div>
            @if($order->instansi)
              <div><strong>Instansi / Prodi:</strong> {{ $order->instansi }}</div>
            @endif
            <div><strong>WhatsApp:</strong> {{ $order->no_wa }}</div>
            @if($order->email_pembeli)
              <div><strong>Email:</strong> {{ $order->email_pembeli }}</div>
            @endif
            <div class="mt-1"><strong>Metode:</strong> {{ $order->metode_pengiriman_label }}</div>
            @if($order->alamat_pengiriman)
              <div class="mt-1">
                <strong>Alamat:</strong>
                {{ implode(', ', array_filter([$order->alamat_pengiriman, $order->kota, $order->provinsi, $order->kode_pos])) }}
              </div>
            @endif
            @if($order->catatan)
              <div class="mt-1"><strong>Catatan:</strong> {{ $order->catatan }}</div>
            @endif
            @if($order->nomor_resi)
              <div class="mt-2 p-2 bg-white border rounded d-flex justify-content-between align-items-center">
                <span><strong>No. Resi:</strong> <span class="text-success fw-bold font-monospace">{{ $order->nomor_resi }}</span></span>
                <button type="button" class="btn btn-sm btn-outline-success py-0 px-2" onclick="copyText('{{ $order->nomor_resi }}', this)">Salin</button>
              </div>
            @endif
          </div>
        </div>

        <div class="col-md-6">
          <div class="p-3 border rounded-3 h-100">
            <h6 class="fw-bold mb-2"><i class="bi bi-receipt text-success me-1"></i> Upload Bukti Transfer</h6>
            <p class="small text-muted mb-2">Setelah transfer ke rekening resmi di atas, unggah foto/screenshot bukti transfer di sini agar admin dapat segera memverifikasi.</p>
            @if($order->bukti_transfer_url)
              <div class="mb-2 d-flex align-items-center gap-2 p-2 bg-light rounded-3">
                <a href="{{ $order->bukti_transfer_url }}" target="_blank" rel="noopener">
                  <img src="{{ $order->bukti_transfer_url }}" alt="Bukti Transfer" class="rounded border" style="height: 54px; width: 54px; object-fit: cover;">
                </a>
                <div class="small">
                  <div class="text-success fw-semibold"><i class="bi bi-check-circle-fill me-1"></i> Bukti transfer sudah diunggah</div>
                  <a href="{{ $order->bukti_transfer_url }}" target="_blank" rel="noopener" class="text-decoration-none">Lihat ukuran penuh</a>
                </div>
              </div>
            @endif
            @if(!$order->isPaidOrCompleted() && $order->status !== 'dibatalkan')
            <form action="{{ route('homepage.pesanan.proof', $order->order_code) }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="input-group input-group-sm">
                <input type="file" name="bukti_transfer" class="form-control" accept="image/*" required>
                <button type="submit" class="btn btn-success fw-semibold px-3">Upload</button>
              </div>
              <div class="form-text">Format JPG, PNG, WEBP maksimal 4 MB.</div>
            </form>
            @endif
          </div>
        </div>
      </div>

      <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between gap-2">
        <a href="{{ route('homepage.katalog') }}" class="btn btn-outline-secondary rounded-pill px-3">
          <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog Buku
        </a>
        <a href="{{ route('homepage.pesanan.track') }}" class="btn btn-outline-success rounded-pill px-3">
          <i class="bi bi-search me-1"></i> Cek Pesanan Lain
        </a>
      </div>
    </div>
  </div>
</section>

<script>
function copyText(text, btn) {
  navigator.clipboard?.writeText(text).then(() => {
    const old = btn.innerHTML;
    btn.innerHTML = '<i class="bi bi-check-lg"></i> Tersalin';
    setTimeout(() => { btn.innerHTML = old; }, 1800);
  });
}

(function initCountdown() {
  const el = document.getElementById('countdownBadge');
  if (!el) return;
  const deadline = new Date(el.dataset.deadline).getTime();
  function tick() {
    const diff = deadline - Date.now();
    if (diff <= 0) {
      el.textContent = 'Waktu Habis';
      el.classList.replace('bg-dark', 'bg-danger');
      return;
    }
    const h = Math.floor(diff / 3600000);
    const m = Math.floor((diff % 3600000) / 60000);
    const s = Math.floor((diff % 60000) / 1000);
    el.textContent = `Sisa ${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
  }
  tick();
  setInterval(tick, 1000);
})();
</script>
@endsection
