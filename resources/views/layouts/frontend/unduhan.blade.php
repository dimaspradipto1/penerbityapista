@extends('layouts.frontend.template')

@section('title', 'Unduhan Naskah — Penerbit Yapista Ibnu Sina')
@section('meta_description', 'Unduh panduan dan dokumen naskah untuk penerbitan buku di Penerbit Yapista Ibnu Sina.')
@section('meta_keywords', 'unduhan naskah, dokumen naskah, penerbit yapista ibnu sina')

@section('content')
@php
  $cleanWa = $cleanWa ?? '';
  if (empty($cleanWa) && !empty($contact->no_wa)) {
      $cleanWa = preg_replace('/[^0-9]/', '', $contact->no_wa);
      if (strpos($cleanWa, '08') === 0) {
          $cleanWa = '628' . substr($cleanWa, 2);
      }
  }
@endphp

<style>
  /* Hero Banner & Breadcrumb (Matches standard site header banner) */
  .download-hero {
    background: #046b26 !important;
    border-bottom: 3px solid #fed802 !important;
    position: relative;
    overflow: hidden;
    padding-top: 26px !important;
    padding-bottom: 22px !important;
  }

  .download-hero-title {
    color: #ffffff !important;
    font-weight: 800 !important;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.35);
    font-size: 26px !important;
    margin-bottom: 6px !important;
    line-height: 1.25 !important;
    font-family: 'Plus Jakarta Sans', sans-serif;
  }

  .download-hero-title em {
    color: #fed802 !important;
    font-style: normal;
  }

  .unduhan-page-body {
    background: #f8fafc;
    min-height: 70vh;
    padding: 45px 0 80px 0;
  }

  /* Main Card (Reflects user screenshot) */
  .downloads-card {
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 12px 36px rgba(15, 23, 42, 0.08);
    border: 1px solid #e2e8f0;
    overflow: hidden;
    max-width: 1080px;
    margin: 0 auto;
  }

  .downloads-top-accent {
    height: 6px;
    background: linear-gradient(90deg, #15803d 0%, #d97706 50%, #15803d 100%);
    width: 100%;
  }

  .downloads-card-header {
    padding: 36px 24px 24px 24px;
    text-align: center;
  }

  .downloads-title {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 32px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 24px;
    letter-spacing: -0.5px;
  }

  /* Table Style */
  .downloads-table-wrap {
    overflow-x: auto;
  }

  .downloads-table {
    width: 100%;
    margin-bottom: 0;
    border-collapse: collapse;
  }

  .downloads-table thead th {
    background: #e1f0fa;
    color: #0f2d4a;
    font-weight: 800;
    font-size: 13.5px;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    padding: 16px 28px;
    border: none;
  }

  .downloads-table tbody tr {
    border-bottom: 1px solid #f1f5f9;
    transition: background 0.15s ease;
  }

  .downloads-table tbody tr:hover {
    background: #f8fafc;
  }

  .downloads-table tbody td {
    padding: 16px 28px;
    font-size: 14.5px;
    vertical-align: middle;
    border: none;
  }

  .downloads-item-name {
    font-weight: 600;
    color: #334155;
    line-height: 1.4;
  }

  .downloads-item-size {
    display: inline-block;
    font-size: 11.5px;
    color: #64748b;
    font-weight: 500;
    margin-left: 8px;
  }

  .downloads-action-link {
    color: #dc2626;
    font-weight: 600;
    text-decoration: none;
    font-size: 14.5px;
    transition: all 0.15s ease;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }

  .downloads-action-link:hover {
    color: #991b1b;
    text-decoration: underline;
  }
</style>

<!-- ═══════════════════════════════════════════════
     1. DOWNLOAD HERO BANNER (GREEN BANNER WITH BREADCRUMB)
═══════════════════════════════════════════════ -->
@include('layouts.frontend.components.breadcrumb-hero', [
    'pageKey' => 'unduhan',
    'heroClass' => 'download-hero'
])

<!-- ═══════════════════════════════════════════════
     2. MAIN CONTENT CARD
═══════════════════════════════════════════════ -->
<div class="unduhan-page-body">
  <div class="container">

    <!-- Main Downloads Card -->
    <div class="downloads-card" data-aos="fade-up" data-aos-duration="700">
      <div class="downloads-top-accent"></div>
      
      <div class="downloads-card-header">
        <h2 class="downloads-title">Unduhan Naskah</h2>
      </div>

      <!-- Table Section -->
      <div class="downloads-table-wrap">
        <table class="downloads-table">
          <thead>
            <tr>
              <th style="text-align: left; width: 75%;">ITEM</th>
              <th style="text-align: right; width: 25%;">DOWNLOAD</th>
            </tr>
          </thead>
          <tbody id="downloadsTableBody">
            @php
              $activeItems = $unduhans ?? collect();
            @endphp

            @forelse($activeItems as $item)
              <tr>
                <td class="text-start">
                  <span class="downloads-item-name">{{ $item->judul }}</span>
                  @if(!empty($item->file_size))
                    <span class="downloads-item-size">({{ $item->file_size }})</span>
                  @endif
                </td>
                <td class="text-end">
                  <a href="{{ $item->download_url }}" {{ $item->download_url !== '#' ? 'target=_blank download' : '' }} class="downloads-action-link">
                    Download
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="2" class="text-center py-5 text-muted">
                  <i class="bi bi-folder-x fs-1 d-block mb-2 text-secondary"></i>
                  Belum ada berkas unduhan yang tersedia.
                </td>
              </tr>
            @endforelse

          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>

@endsection
