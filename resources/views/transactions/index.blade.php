@extends('layouts.app')

@section('title', 'Manajemen Transaksi')

@section('content')
<style>
@keyframes blinker {
  50% { opacity: 0.3; }
}
.blink-effect {
  animation: blinker 1.5s linear infinite;
}
</style>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h3 class="fw-bold text-dark mb-0">Transaksi Laundry</h3>
                <p class="text-muted mb-0">Kelola dan pantau transaksi cucian pelanggan</p>
            </div>
            
            @if (auth()->user()->role === 'operator' || auth()->user()->role === 'admin')
                <a href="{{ route('transactions.create') }}" class="btn btn-premium">
                    <i class="fa-solid fa-plus me-2"></i> Buat Transaksi Baru
                </a>
            @endif
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Advanced Filter & Search Card -->
        <div class="card card-premium mb-4">
            <div class="card-premium-header">
                <span class="fs-6 fw-bold"><i class="fa-solid fa-filter text-indigo me-2"></i>Filter & Cari Transaksi</span>
            </div>
            <div class="card-premium-body">
                <form action="{{ route('transactions.index') }}" method="GET" class="row g-3">
                    <!-- Text Search -->
                    <div class="col-md-3 col-12">
                        <label for="search" class="form-label fw-semibold">Kata Kunci Cari</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
                            <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Invoice ID, Nama, No. HP, No. Antrean">
                        </div>
                    </div>

                    <!-- Status Progres -->
                    <div class="col-md-2 col-6">
                        <label for="order_status" class="form-label fw-semibold">Status Progres</label>
                        <select class="form-select" id="order_status" name="order_status">
                            <option value="all">-- Semua Status --</option>
                            <option value="waiting" {{ request('order_status') === 'waiting' ? 'selected' : '' }}>Waiting</option>
                            <option value="processing" {{ request('order_status') === 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="washing" {{ request('order_status') === 'washing' ? 'selected' : '' }}>Washing</option>
                            <option value="drying" {{ request('order_status') === 'drying' ? 'selected' : '' }}>Drying</option>
                            <option value="ironing" {{ request('order_status') === 'ironing' ? 'selected' : '' }}>Ironing</option>
                            <option value="packing" {{ request('order_status') === 'packing' ? 'selected' : '' }}>Packing</option>
                            <option value="finished" {{ request('order_status') === 'finished' ? 'selected' : '' }}>Finished</option>
                            <option value="picked_up" {{ request('order_status') === 'picked_up' ? 'selected' : '' }}>Picked Up</option>
                            <option value="cancelled" {{ request('order_status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <!-- Status Pembayaran -->
                    <div class="col-md-2 col-6">
                        <label for="payment_status" class="form-label fw-semibold">Status Bayar</label>
                        <select class="form-select" id="payment_status" name="payment_status">
                            <option value="all">-- Semua Status --</option>
                            <option value="unpaid" {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            <option value="partial" {{ request('payment_status') === 'partial' ? 'selected' : '' }}>Partial</option>
                            <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="refund" {{ request('payment_status') === 'refund' ? 'selected' : '' }}>Refund</option>
                        </select>
                    </div>

                    <!-- Paket Layanan -->
                    <div class="col-md-2 col-6">
                        <label for="service_id" class="form-label fw-semibold">Layanan</label>
                        <select class="form-select" id="service_id" name="service_id">
                            <option value="all">-- Semua Layanan --</option>
                            @foreach ($services as $s)
                                <option value="{{ $s->id }}" {{ request('service_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Date Range -->
                    <div class="col-md-4 col-12">
                        <label class="form-label fw-semibold">Rentang Tanggal</label>
                        <div class="d-flex gap-2 flex-wrap flex-md-nowrap align-items-center">
                            <input type="date" class="form-control p-2" id="start_date" name="start_date" value="{{ request('start_date') }}" style="font-size: 0.85rem;">
                            <span class="d-none d-md-inline fw-bold text-muted">-</span>
                            <input type="date" class="form-control p-2" id="end_date" name="end_date" value="{{ request('end_date') }}" style="font-size: 0.85rem;">
                        </div>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                        <a href="{{ route('transactions.index') }}" class="btn btn-light px-3">Reset Filter</a>
                        <button type="submit" class="btn btn-premium px-4">Cari & Saring <i class="fa-solid fa-filter ms-1"></i></button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card card-premium">
            <div class="card-premium-header">
                <span class="fs-5 fw-bold"><i class="fa-solid fa-file-invoice-dollar text-indigo me-2"></i>Daftar Transaksi</span>
            </div>
            <div class="card-premium-body">
                <div class="table-responsive">
                    <table class="table table-hover table-custom table-striped datatable align-middle w-100">
                        <thead>
                            <tr>
                                <th>Antrean & Nota</th>
                                <th>Pelanggan</th>
                                <th>Layanan</th>
                                <th>Berat (Qty)</th>
                                <th>Total Bayar</th>
                                <th>Status Progres</th>
                                <th>Status Bayar</th>
                                <th>Estimasi Selesai</th>
                                <th style="width: 120px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transactions as $t)
                                <tr>
                                    <td>
                                        <span class="badge bg-indigo d-block mb-1">Q-{{ str_pad($t->queue_number, 3, '0', STR_PAD_LEFT) }}</span>
                                        <div class="fw-semibold text-dark">{{ $t->invoice_code }}</div>
                                        <small class="text-muted">{{ $t->transaction_date->format('d M Y H:i') }} WIB</small>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $t->customer->name }}</div>
                                        <small class="text-muted"><i class="fa-solid fa-phone"></i> {{ $t->customer->phone }}</small>
                                    </td>
                                    <td>
                                        @if($t->details->count() > 1)
                                            <div class="fw-semibold text-primary">Multi-Layanan ({{ $t->details->count() }} item)</div>
                                            <small class="text-muted">Lihat Rincian</small>
                                        @elseif($t->details->count() == 1)
                                            <div class="fw-semibold">{{ $t->details->first()->service->name ?? '-' }}</div>
                                            <small class="text-muted">Rp {{ number_format($t->details->first()->price ?? 0, 0, ',', '.') }}/kg</small>
                                        @else
                                            <div class="fw-semibold text-danger">Kosong</div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($t->details->count() > 1)
                                            <span class="fw-bold">{{ number_format($t->details->sum('qty'), 2, ',', '.') }}</span> <span class="text-muted">kg (Total)</span>
                                        @elseif($t->details->count() == 1)
                                            <span class="fw-bold">{{ number_format($t->details->first()->qty ?? 0, 2, ',', '.') }}</span> <span class="text-muted">kg</span>
                                        @else
                                            <span class="fw-bold">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-bold text-indigo" style="color: var(--primary-color);">
                                            Rp {{ number_format($t->grand_total, 0, ',', '.') }}
                                        </div>
                                        <small class="text-muted" style="font-size: 0.75rem;">
                                            (Pajak {{ (float)$t->tax_rate }}%)
                                        </small>
                                    </td>
                                    <td>
                                        @if ($t->order_status === 'waiting')
                                            <span class="badge bg-warning text-dark uppercase">Waiting</span>
                                        @elseif ($t->order_status === 'processing')
                                            <span class="badge bg-primary uppercase">Processing</span>
                                        @elseif (in_array($t->order_status, ['washing', 'drying', 'ironing', 'packing']))
                                            <span class="badge bg-info uppercase">{{ $t->order_status }}</span>
                                        @elseif ($t->order_status === 'finished')
                                            <span class="badge bg-success uppercase">Finished</span>
                                        @elseif ($t->order_status === 'picked_up')
                                            <span class="badge bg-dark uppercase">Picked Up</span>
                                        @else
                                            <span class="badge bg-danger uppercase">Cancelled</span>
                                        @endif

                                        @if($t->isOverdue())
                                            <span class="badge bg-danger text-white blink-effect d-block mt-1 text-xs">OVERDUE</span>
                                        @endif

                                        @if($t->isReadyForPickupWarning())
                                            <span class="badge bg-warning text-dark d-block mt-1 text-xs" style="white-space: normal;">BELUM DIAMBIL >3 HARI</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($t->payment_status === 'unpaid')
                                            <span class="badge bg-danger uppercase">Unpaid</span>
                                        @elseif ($t->payment_status === 'partial')
                                            <span class="badge bg-warning text-dark uppercase">Partial</span>
                                        @elseif ($t->payment_status === 'paid')
                                            <span class="badge bg-success uppercase">Paid</span>
                                        @else
                                            <span class="badge bg-info uppercase">Refund</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($t->estimated_finish_time)
                                            <div class="fw-semibold text-dark">{{ $t->estimated_finish_time->format('d M Y') }}</div>
                                            <small class="text-muted">{{ $t->estimated_finish_time->format('H:i') }} WIB</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex flex-column gap-1">
                                            <a href="{{ route('transactions.show', $t->id) }}" class="btn btn-sm btn-indigo fw-bold w-100">
                                                <i class="fa-solid fa-eye me-1"></i> Detail
                                            </a>
                                            
                                            <a href="{{ route('transactions.receipt', $t->id) }}" target="_blank" class="btn btn-sm btn-outline-primary fw-bold w-100">
                                                <i class="fa-solid fa-print me-1"></i> Struk
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $transactions->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
