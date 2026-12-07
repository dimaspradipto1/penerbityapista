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
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kode pesanan, nama pembeli, atau WA...">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach($statusLabels as $key => $info)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $info['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel"></i> Filter</button>
                @if(request()->hasAny(['q', 'status']))
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode & Tanggal</th>
                        <th>Pembeli</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th width="140" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    @php $st = $order->status_info; @endphp
                    <tr>
                        <td>
                            <div class="fw-bold text-dark">{{ $order->order_code }}</div>
                            <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $order->nama_pembeli }}</div>
                            <small class="text-muted">{{ $order->no_wa }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $order->items->sum('qty') }} item</span>
                            <div class="small text-muted">{{ $order->metode_pengiriman_label }}</div>
                        </td>
                        <td>
                            <div class="fw-bold text-success">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
                            @if($order->bukti_transfer)
                                <small class="text-info"><i class="bi bi-paperclip"></i> Ada bukti bayar</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $st['badge'] }}">{{ $st['label'] }}</span>
                            @if($order->nomor_resi)
                                <div class="small text-muted mt-1">Resi: {{ $order->nomor_resi }}</div>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary" title="Kelola">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                            <a href="{{ route('orders.invoice', $order) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Cetak Invoice">
                                <i class="bi bi-printer"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">Belum ada pesanan masuk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $orders->links() }}</div>
    </div>
</div>
@endsection
