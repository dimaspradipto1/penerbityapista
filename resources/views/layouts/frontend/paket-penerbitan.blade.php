@extends('layouts.frontend.template')

@section('title', 'Paket Penerbitan Buku — Penerbit Yapista Ibnu Sina')
@section('meta_description', 'Informasi lengkap biaya dan fasilitas Paket Penerbitan Buku (Paket Standar & Paket Lengkap + HKI) ber-ISBN resmi Perpusnas di Penerbit Yapista Ibnu Sina Batam.')
@section('meta_keywords', 'paket penerbitan buku, biaya terbit buku isbn, penerbit yapista ibnu sina, paket penerbitan hki, penerbit buku batam')

@section('content')
<section style="background: linear-gradient(135deg, #023814 0%, #046B26 100%); padding: 54px 0 46px; color: #ffffff;">
  <div class="container text-center">
    <span class="badge rounded-pill mb-2 px-3 py-2" style="background: rgba(254, 216, 2, 0.2); color: #FED802; font-weight: 700;">
      <i class="bi bi-patch-check-fill me-1"></i> Anggota IKAPI Kepri No. 014/KEPRI/2024
    </span>
    <h1 class="fw-bold text-white mb-2" style="font-size: clamp(1.75rem, 3.2vw, 2.5rem); color: #ffffff !important;">
      Layanan Paket Penerbitan Naskah Siap Terbit
    </h1>
    <p class="mb-0 opacity-90 mx-auto" style="max-width: 680px;">
      Wujudkan karya ilmiah, buku ajar, monograf, dan buku referensi Anda menjadi terbitan ber-ISBN resmi bersama Penerbit Yayasan Pendidikan Ibnu Sina Batam.
    </p>
  </div>
</section>

@include('layouts.frontend.components.paket-penerbitan-section', ['pakets' => $pakets, 'hideMoreLink' => true])

<section class="py-5 bg-white border-top">
  <div class="container" style="max-width: 900px;">
    <div class="rounded-4 p-4 p-md-5 text-center shadow-sm" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border: 1.5px solid #bbf7d0;">
      <h4 class="fw-bold text-dark mb-2">Siap Mengirimkan Naskah Anda?</h4>
      <p class="text-muted small mb-4 mx-auto" style="max-width: 600px;">
        Unduh template naskah resmi kami terlebih dahulu agar proses layout lebih cepat, atau pelajari pertanyaan yang sering diajukan seputar penerbitan.
      </p>
      <div class="d-flex flex-wrap justify-content-center gap-2">
        <a href="{{ route('homepage.template-dokumen') }}" class="btn btn-success rounded-pill px-4 fw-semibold">
          <i class="bi bi-file-earmark-word me-1"></i> Template &amp; Panduan Naskah
        </a>
        <a href="{{ route('homepage.faq') }}" class="btn btn-outline-success rounded-pill px-4 fw-semibold">
          <i class="bi bi-question-circle me-1"></i> Baca FAQ Penerbitan
        </a>
      </div>
    </div>
  </div>
</section>
@endsection
