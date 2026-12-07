@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Pesanan & Penjualan Buku</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Pesanan Buku</li>
        </ol>
    </nav>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm mb-0"><div class="card-body py-3">
            <div class="text-muted small">Total Pesanan</div>
            <div class="fs-4 fw-bold">{{ $summary['total_orders'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm mb-0"><div class="card-body py-3">
            <div class="text-muted small">Menunggu Bayar / Verifikasi</div>
            <div class="fs-4 fw-bold text-warning">{{ $summary['menunggu'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm mb-0"><div class="card-body py-3">
            <div class="text-muted small">Diproses / Dikirim</div>
            <div class="fs-4 fw-bold text-primary">{{ $summary['diproses'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm mb-0"><div class="card-body py-3">
            <div class="text-muted small">Total Omzet Lunas</div>
            <div class="fs-5 fw-bold text-success">Rp {{ number_format($summary['omzet'], 0, ',', '.') }}</div>
        </div></div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body pt-4">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-5">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    @foreach($statusLabels as $key => $info)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $info['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                @if(request()->hasAny(['q', 'status']))
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter</a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table id="ordersDataTable" class="table table-striped table-bordered table-hover align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th>Kode &amp; Tanggal</th>
                        <th>Pembeli</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th width="140" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    @php
                        $st = $order->status_info;
                        $badgeTextClass = in_array($st['badge'], ['warning', 'info'], true) ? 'text-dark' : 'text-white';
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-bold text-dark">{{ $order->order_code }}</div>
                            <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $order->nama_pembeli }}</div>
                            <small class="text-muted">{{ $order->no_wa }}</small>
                        </td>
                        <td>
                            <span class="badge" style="background:#f1f5f9;color:#1e293b;border:1px solid #cbd5e1;font-weight:600;">{{ $order->items->sum('qty') }} item</span>
                            <div class="small text-muted">{{ $order->metode_pengiriman_label }}</div>
                        </td>
                        <td>
                            <div class="fw-bold text-success">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
                            @if($order->bukti_transfer)
                                <small class="text-primary fw-semibold"><i class="bi bi-paperclip"></i> Ada bukti bayar</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $st['badge'] }} {{ $badgeTextClass }}">{{ $st['label'] }}</span>
                            @if($order->nomor_resi)
                                <div class="small text-muted mt-1">Resi: {{ $order->nomor_resi }}</div>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary" title="Kelola">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                            <a href="{{ route('orders.invoice', $order) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Cetak Invoice">
                                <i class="bi bi-printer"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#ordersDataTable').DataTable({
        pageLength: 10,
        order: [],
        columnDefs: [{ orderable: false, targets: [5] }],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ pesanan",
            infoEmpty: "Belum ada pesanan masuk",
            zeroRecords: "Tidak ada pesanan yang cocok",
            paginate: { previous: "Sebelumnya", next: "Berikutnya" }
        }
    });
});
</script>
@endpush
