@extends('layouts.app')

@section('title', 'Rincian Transaksi ' . $transaction->invoice_code)

@section('content')
<div class="row">
    <div class="col-12 mb-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <a href="{{ route('transactions.index') }}" class="text-decoration-none text-muted">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar Transaksi
            </a>
            <h3 class="fw-bold text-dark mt-2 mb-0">Invoice ID: {{ $transaction->invoice_code }}</h3>
            <p class="text-muted mb-0">Nomor Antrean: <span class="badge bg-indigo fs-6">Q-{{ str_pad($transaction->queue_number, 3, '0', STR_PAD_LEFT) }}</span></p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('transactions.receipt', $transaction->id) }}" target="_blank" class="btn btn-outline-premium px-4">
                <i class="fa-solid fa-print me-1"></i> Cetak Struk
            </a>
        </div>
    </div>
</div>

@if ($transaction->isOverdue())
    <div class="alert alert-danger mb-4 d-flex align-items-center shadow-sm">
        <i class="fa-solid fa-triangle-exclamation fs-3 me-3"></i>
        <div>
            <h5 class="alert-heading fw-bold mb-0">TRANSAKSI TERLAMBAT (OVERDUE)</h5>
            <span>Waktu saat ini telah melewati batas estimasi penyelesaian pengerjaan laundry!</span>
        </div>
    </div>
@endif

@if ($transaction->isReadyForPickupWarning())
    <div class="alert alert-warning mb-4 d-flex align-items-center shadow-sm">
        <i class="fa-solid fa-circle-exclamation fs-3 me-3 text-dark"></i>
        <div>
            <h5 class="alert-heading fw-bold mb-0 text-dark">PERINGATAN: BELUM DIAMBIL</h5>
            <span class="text-dark">Laundry telah selesai dikerjakan lebih dari 3 hari yang lalu, namun belum diambil oleh pelanggan!</span>
        </div>
    </div>
@endif

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="fa-solid fa-circle-xmark me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <!-- Left Column: Details & Payments -->
    <div class="col-lg-7 col-12 mb-4">
        <!-- Invoice Information Card -->
        <div class="card card-premium mb-4">
            <div class="card-premium-header">
                <span class="fs-5 fw-bold"><i class="fa-solid fa-file-invoice text-indigo me-2"></i>Detail Billing & Pelanggan</span>
            </div>
            <div class="card-premium-body">
                <div class="row g-3">
                    <div class="col-md-6 col-12">
                        <small class="text-muted uppercase fw-bold fs-xs d-block">Pelanggan</small>
                        <span class="fw-bold fs-5 text-dark">{{ $transaction->customer->name }}</span>
                        <div class="text-muted" style="font-size: 0.9rem;">
                            <i class="fa-solid fa-phone me-1"></i> {{ $transaction->customer->phone }}
                        </div>
                        <div class="text-muted" style="font-size: 0.9rem;">
                            <i class="fa-solid fa-location-dot me-1"></i> {{ $transaction->customer->address }}
                        </div>
                    </div>
                    <div class="col-md-6 col-12 text-md-end text-start">
                        <small class="text-muted uppercase fw-bold fs-xs d-block">Status Transaksi</small>
                        <div class="mb-2">
                            @if ($transaction->order_status === 'waiting')
                                <span class="badge bg-warning text-dark uppercase">Waiting</span>
                            @elseif ($transaction->order_status === 'processing')
                                <span class="badge bg-primary uppercase">Processing</span>
                            @elseif (in_array($transaction->order_status, ['washing', 'drying', 'ironing', 'packing']))
                                <span class="badge bg-info uppercase">{{ $transaction->order_status }}</span>
                            @elseif ($transaction->order_status === 'finished')
                                <span class="badge bg-success uppercase">Finished</span>
                            @elseif ($transaction->order_status === 'picked_up')
                                <span class="badge bg-dark uppercase">Picked Up</span>
                            @else
                                <span class="badge bg-danger uppercase">Cancelled</span>
                            @endif

                            @if ($transaction->payment_status === 'unpaid')
                                <span class="badge bg-danger uppercase">Unpaid</span>
                            @elseif ($transaction->payment_status === 'partial')
                                <span class="badge bg-warning text-dark uppercase">Partial</span>
                            @elseif ($transaction->payment_status === 'paid')
                                <span class="badge bg-success uppercase">Paid</span>
                            @else
                                <span class="badge bg-info uppercase">Refund</span>
                            @endif
                        </div>
                        
                        <small class="text-muted uppercase fw-bold fs-xs d-block">Operator Pembuat</small>
                        <span class="text-dark">{{ $transaction->user->name }}</span>
                    </div>

                    <div class="col-12"><hr class="my-1"></div>

                    <div class="col-12">
                        <small class="text-muted uppercase fw-bold fs-xs d-block mb-2">Rincian Layanan</small>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Layanan</th>
                                        <th class="text-end">Tarif</th>
                                        <th class="text-end">Berat/Qty</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transaction->details as $detail)
                                    <tr>
                                        <td>{{ $detail->service->name ?? '-' }}</td>
                                        <td class="text-end">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                        <td class="text-end">{{ number_format($detail->qty, 2) }}</td>
                                        <td class="text-end fw-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="col-12"><hr class="my-1"></div>

                    <div class="col-md-6 col-12">
                        <small class="text-muted uppercase fw-bold fs-xs d-block">Tanggal Masuk</small>
                        <span class="text-dark">{{ $transaction->transaction_date->format('d M Y H:i') }} WIB</span>
                        <small class="text-muted uppercase fw-bold fs-xs d-block mt-2">Estimasi Selesai</small>
                        <span class="{{ $transaction->isOverdue() ? 'text-danger fw-bold' : 'text-dark' }}">
                            {{ $transaction->estimated_finish_time ? $transaction->estimated_finish_time->format('d M Y H:i') : '-' }} WIB
                        </span>
                    </div>
                    <div class="col-md-6 col-12 text-md-end">
                        <small class="text-muted uppercase fw-bold fs-xs d-block">Tanggal Pengambilan</small>
                        <span class="text-dark">{{ $transaction->pickup_date ? $transaction->pickup_date->format('d M Y H:i') . ' WIB' : 'Belum diambil' }}</span>
                    </div>

                    <div class="col-12"><hr class="my-2"></div>

                    <div class="col-12 bg-light p-3 rounded border">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal:</span>
                            <span class="text-dark">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">PPN ({{ (float)$transaction->tax_rate }}%):</span>
                            <span class="text-dark">Rp {{ number_format($transaction->tax, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 fw-bold fs-5">
                            <span class="text-dark">Grand Total:</span>
                            <span class="text-indigo" style="color: var(--primary-color);">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Dibayar:</span>
                            <span class="text-success fw-semibold">Rp {{ number_format($transaction->amount_paid, 0, ',', '.') }}</span>
                        </div>
                        @if ($transaction->remaining_balance > 0)
                            <div class="d-flex justify-content-between mb-0 text-danger fw-bold">
                                <span>Sisa Tagihan:</span>
                                <span>Rp {{ number_format($transaction->remaining_balance, 0, ',', '.') }}</span>
                            </div>
                        @else
                            <div class="d-flex justify-content-between mb-0 text-success fw-bold">
                                <span>Sisa Tagihan (Lunas):</span>
                                <span>Rp 0</span>
                            </div>
                        @endif

                        @if ($transaction->overpayment_amount > 0)
                            <div class="d-flex justify-content-between mb-0 text-info fw-bold mt-2">
                                <span>Kelebihan Bayar:</span>
                                <span>Rp {{ number_format($transaction->overpayment_amount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment History Card -->
        <div class="card card-premium">
            <div class="card-premium-header d-flex justify-content-between align-items-center">
                <span class="fs-5 fw-bold"><i class="fa-solid fa-history text-indigo me-2"></i>Riwayat Pembayaran</span>
                @if ($transaction->remaining_balance > 0 && $transaction->order_status !== 'cancelled' && (auth()->user()->role === 'operator' || auth()->user()->role === 'admin'))
                    <button type="button" class="btn btn-premium btn-sm" data-bs-toggle="modal" data-bs-target="#paymentModal">
                        <i class="fa-solid fa-plus me-1"></i> Catat Bayar
                    </button>
                @endif
            </div>
            <div class="card-premium-body">
                @if ($transaction->payments->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="fa-solid fa-credit-card fs-2 mb-2"></i>
                        <p class="mb-0">Belum ada riwayat pembayaran yang tercatat.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Metode</th>
                                    <th>Operator</th>
                                    <th class="text-end">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transaction->payments as $p)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $p->payment_date->format('d M Y H:i') }}</div>
                                            <small class="text-muted">{{ $p->notes ?? '-' }}</small>
                                        </td>
                                        <td><span class="badge bg-secondary">{{ $p->payment_method }}</span></td>
                                        <td>{{ $p->user->name }}</td>
                                        <td class="text-end fw-bold text-success">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Column: Timeline & Update Progress -->
    <div class="col-lg-5 col-12 mb-4">
        <!-- Update Progres Card -->
        @if ($transaction->order_status !== 'picked_up' && $transaction->order_status !== 'cancelled' && auth()->user()->can('update-transaction'))
            <div class="card card-premium mb-4">
                <div class="card-premium-header">
                    <span class="fs-5 fw-bold"><i class="fa-solid fa-spinner text-indigo me-2"></i>Update Progres Laundry</span>
                </div>
                <div class="card-premium-body">
                    <form action="{{ route('transactions.updateStatus', $transaction->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="order_status" class="form-label fw-semibold">Status Pengerjaan Baru</label>
                            <select class="form-select" id="order_status" name="order_status" required>
                                <option value="waiting" {{ $transaction->order_status === 'waiting' ? 'selected' : '' }}>Waiting (Menunggu Antrean)</option>
                                <option value="processing" {{ $transaction->order_status === 'processing' ? 'selected' : '' }}>Processing (Masuk Keranjang)</option>
                                <option value="washing" {{ $transaction->order_status === 'washing' ? 'selected' : '' }}>Washing (Proses Cuci)</option>
                                <option value="drying" {{ $transaction->order_status === 'drying' ? 'selected' : '' }}>Drying (Proses Pengeringan)</option>
                                <option value="ironing" {{ $transaction->order_status === 'ironing' ? 'selected' : '' }}>Ironing (Proses Setrika)</option>
                                <option value="packing" {{ $transaction->order_status === 'packing' ? 'selected' : '' }}>Packing (Proses Packing)</option>
                                <option value="finished" {{ $transaction->order_status === 'finished' ? 'selected' : '' }}>Finished (Selesai Dikerjakan)</option>
                                <option value="picked_up" {{ $transaction->order_status === 'picked_up' ? 'selected' : '' }}>Picked Up (Diambil Pelanggan)</option>
                                <option value="cancelled" {{ $transaction->order_status === 'cancelled' ? 'selected' : '' }}>Cancelled (Dibatalkan)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="status_notes" class="form-label fw-semibold">Catatan Progres (Opsional)</label>
                            <textarea class="form-control" id="status_notes" name="notes" rows="2" placeholder="Contoh: Baju luntur dipisah, sudah disetrika rapi..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-premium w-100">
                            Perbarui Status <i class="fa-solid fa-angle-right ms-1"></i>
                        </button>
                    </form>
                </div>
            </div>
        @endif

        <!-- Timeline Card -->
        <div class="card card-premium">
            <div class="card-premium-header">
                <span class="fs-5 fw-bold"><i class="fa-solid fa-route text-indigo me-2"></i>Timeline Progres Cucian</span>
            </div>
            <div class="card-premium-body">
                <div class="timeline" style="position: relative; padding-left: 1.5rem;">
                    <!-- Line decoration -->
                    <div style="position: absolute; top: 0; bottom: 0; left: 6px; width: 2px; background-color: #e2e8f0;"></div>

                    @foreach ($transaction->timelines as $t)
                        <div class="mb-4" style="position: relative;">
                            <!-- Node dot -->
                            <div style="position: absolute; left: -22px; top: 5px; width: 10px; height: 10px; border-radius: 50%; background-color: var(--primary-color); border: 2px solid #fff;"></div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-indigo uppercase text-xs" style="font-size: 0.75rem;">
                                    {{ strtoupper($t->status) }}
                                </span>
                                <small class="text-muted">{{ $t->created_at->format('d M H:i') }} WIB</small>
                            </div>
                            <div class="text-dark fw-semibold mt-1" style="font-size: 0.9rem;">{{ $t->notes }}</div>
                            <small class="text-muted d-block" style="font-size: 0.8rem;">
                                <i class="fa-solid fa-user me-1"></i> Diperbarui oleh: {{ $t->user->name }}
                            </small>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Catat Bayar Cicilan -->
@if ($transaction->remaining_balance > 0)
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="paymentModalLabel"><i class="fa-solid fa-credit-card me-2 text-indigo"></i>Catat Pembayaran Cicilan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('transactions.addPayment', $transaction->id) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3 text-center bg-light p-3 rounded border">
                            <span class="text-muted fs-sm uppercase d-block">Sisa Tagihan</span>
                            <span class="fw-bold fs-4 text-danger">Rp {{ number_format($transaction->remaining_balance, 0, ',', '.') }}</span>
                        </div>

                        <div class="mb-3">
                            <label for="amount" class="form-label fw-semibold">Nominal Pembayaran (Rp) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" id="amount" name="amount" value="{{ $transaction->remaining_balance }}" min="0.01" required>
                        </div>

                        <div class="mb-3">
                            <label for="payment_method_modal" class="form-label fw-semibold">Metode Pembayaran <span class="text-danger">*</span></label>
                            <select class="form-select" id="payment_method_modal" name="payment_method" required>
                                <option value="Cash" selected>Cash</option>
                                <option value="Transfer">Transfer</option>
                                <option value="QRIS">QRIS</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="payment_notes" class="form-label fw-semibold">Catatan Pembayaran (Opsional)</label>
                            <textarea class="form-control" id="payment_notes" name="notes" rows="2" placeholder="Contoh: Pelunasan postpaid, Cicilan DP 2, dll"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-premium">Simpan Pembayaran <i class="fa-solid fa-save ms-1"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif


@endsection
