@extends('layouts.frontend.template')

@section('title', 'Cek Status Pesanan — Penerbit Yapista Ibnu Sina')

@section('content')
<section class="py-5" style="background: #f8fafc; min-height: 60vh;">
  <div class="container" style="max-width: 560px;">
    <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5 text-center">
      <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 64px; height: 64px; background: rgba(4,107,38,.1); color: #046B26;">
        <i class="bi bi-box-seam fs-2"></i>
      </div>
      <h1 class="h4 fw-bold mb-2">Cek Status Pesanan Buku</h1>
      <p class="text-muted small mb-4">Masukkan kode pesanan Anda (contoh: <code>YP-20261207-001</code>) untuk melihat status pembayaran, nomor resi, atau mengunduh E-Book.</p>

      @if(session('error'))
        <div class="alert alert-danger small text-start">{{ session('error') }}</div>
      @endif

      <form action="{{ route('homepage.pesanan.track') }}" method="GET">
        <div class="input-group input-group-lg mb-3">
          <input type="text" name="kode" class="form-control" placeholder="Masukkan kode pesanan..." required>
          <button type="submit" class="btn btn-success fw-semibold px-4">Cek</button>
        </div>
      </form>
      <a href="{{ route('homepage.katalog') }}" class="small text-success text-decoration-none">← Kembali ke Katalog Buku</a>
    </div>
  </div>
</section>
@endsection
