@php
    $activeStep = $step ?? 1;
    $steps = [
        1 => ['label' => 'Keranjang Belanja', 'icon' => 'bi-cart3'],
        2 => ['label' => 'Checkout & Pengiriman', 'icon' => 'bi-truck'],
        3 => ['label' => 'Pembayaran & Konfirmasi', 'icon' => 'bi-patch-check'],
    ];
@endphp

<style>
  .yp-stepper {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0;
    margin-bottom: 28px;
  }
  .yp-step-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.88rem;
    font-weight: 600;
    color: #94a3b8;
  }
  .yp-step-circle {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #e2e8f0;
    color: #64748b;
    font-weight: 700;
    font-size: 0.85rem;
    flex-shrink: 0;
  }
  .yp-step-item.is-active {
    color: #046B26;
  }
  .yp-step-item.is-active .yp-step-circle {
    background: #046B26;
    color: #ffffff;
    box-shadow: 0 0 0 4px rgba(4, 107, 38, 0.16);
  }
  .yp-step-item.is-done {
    color: #023814;
  }
  .yp-step-item.is-done .yp-step-circle {
    background: #16a34a;
    color: #ffffff;
  }
  .yp-step-line {
    height: 2px;
    width: 48px;
    background: #cbd5e1;
    margin: 0 12px;
    border-radius: 2px;
  }
  .yp-step-line.is-done {
    background: #16a34a;
  }
  @media (max-width: 576px) {
    .yp-step-label { display: none; }
    .yp-step-item.is-active .yp-step-label { display: inline; }
    .yp-step-line { width: 24px; margin: 0 8px; }
  }
</style>

<div class="yp-stepper" aria-label="Tahapan Belanja">
  @foreach($steps as $num => $info)
    @php
      $state = $num < $activeStep ? 'is-done' : ($num === $activeStep ? 'is-active' : '');
    @endphp
    <div class="yp-step-item {{ $state }}">
      <span class="yp-step-circle">
        @if($num < $activeStep)
          <i class="bi bi-check-lg"></i>
        @else
          {{ $num }}
        @endif
      </span>
      <span class="yp-step-label">{{ $info['label'] }}</span>
    </div>
    @if(!$loop->last)
      <div class="yp-step-line {{ $num < $activeStep ? 'is-done' : '' }}"></div>
    @endif
  @endforeach
</div>
