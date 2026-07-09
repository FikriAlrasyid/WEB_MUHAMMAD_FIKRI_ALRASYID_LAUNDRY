@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <h3 class="fw-bold text-dark mb-0">Laporan Penjualan</h3>
        <p class="text-muted">Analisis pendapatan dan performa laundry</p>
    </div>
</div>

<!-- Date Range Filter Form -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card card-premium">
            <div class="card-premium-body">
                <form action="{{ route('reports.index') }}" method="GET" class="row align-items-end g-3">
                    <div class="col-md-4">
                        <label for="start_date" class="form-label fw-semibold">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}">
                    </div>
                    <div class="col-md-4">
                        <label for="end_date" class="form-label fw-semibold">Tanggal Selesai</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}">
                    </div>
                    <div class="col-md-4">
                        <div class="row g-2">
                            <div class="col-6 d-grid">
                                <button type="submit" class="btn btn-premium py-2">
                                    <i class="fa-solid fa-filter me-1"></i> Filter
                                </button>
                            </div>
                            <div class="col-6 d-grid">
                                <a href="#" id="printPdfBtn" class="btn btn-danger py-2 fw-semibold">
                                    <i class="fa-solid fa-file-pdf me-1"></i> Cetak PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Key Performance Indicators (KPI) Stats Cards -->
<div class="row mb-4">
    <!-- Total Pendapatan Card -->
    <div class="col-lg-3 col-md-6 col-12 mb-3">
        <div class="card border-0 shadow-sm" style="border-radius: 12px; background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%); color: #ffffff;">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-white-50 text-uppercase fw-bold" style="font-size: 0.8rem; letter-spacing: 0.5px;">Total Pendapatan</span>
                    <h2 class="fw-extrabold mb-1 mt-1" style="font-weight: 800; font-size: 1.6rem;">Rp {{ number_format($totalEarnings, 0, ',', '.') }}</h2>
                    <span class="text-white-50" style="font-size: 0.8rem;">Pendapatan kotor</span>
                </div>
                <div class="bg-white bg-opacity-10 p-3 rounded-circle text-white">
                    <i class="fa-solid fa-wallet fs-2" style="width: 32px; height: 32px; text-align: center; line-height: 32px;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Pengeluaran Card -->
    <div class="col-lg-3 col-md-6 col-12 mb-3">
        <div class="card border-0 shadow-sm" style="border-radius: 12px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: #ffffff;">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-white-50 text-uppercase fw-bold" style="font-size: 0.8rem; letter-spacing: 0.5px;">Total Pengeluaran</span>
                    <h2 class="fw-extrabold mb-1 mt-1" style="font-weight: 800; font-size: 1.6rem;">Rp {{ number_format($expensesTotal, 0, ',', '.') }}</h2>
                    <span class="text-white-50" style="font-size: 0.8rem;">Biaya operasional</span>
                </div>
                <div class="bg-white bg-opacity-10 p-3 rounded-circle text-white">
                    <i class="fa-solid fa-file-invoice fs-2" style="width: 32px; height: 32px; text-align: center; line-height: 32px;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Laba Bersih Card -->
    <div class="col-lg-3 col-md-6 col-12 mb-3">
        <div class="card border-0 shadow-sm" style="border-radius: 12px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: #ffffff;">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-white-50 text-uppercase fw-bold" style="font-size: 0.8rem; letter-spacing: 0.5px;">Laba Bersih (Net Profit)</span>
                    <h2 class="fw-extrabold mb-1 mt-1" style="font-weight: 800; font-size: 1.6rem;">Rp {{ number_format($netProfit, 0, ',', '.') }}</h2>
                    <span class="text-white-50" style="font-size: 0.8rem;">Bersih diterima</span>
                </div>
                <div class="bg-white bg-opacity-10 p-3 rounded-circle text-white">
                    <i class="fa-solid fa-coins fs-2" style="width: 32px; height: 32px; text-align: center; line-height: 32px;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Transaksi & Rata-rata row -->
    <div class="col-lg-3 col-md-6 col-12">
        <div class="row">
            <div class="col-12 mb-2">
                <div class="card border-0 shadow-sm bg-dark text-white" style="border-radius: 8px;">
                    <div class="card-body p-2 px-3 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-white-50" style="font-size: 0.75rem;">Total Transaksi</span>
                            <div class="fw-bold" style="font-size: 1.1rem;">{{ $totalTransactions }} Transaksi</div>
                        </div>
                        <i class="fa-solid fa-receipt text-white-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card border-0 shadow-sm bg-info text-white" style="border-radius: 8px;">
                    <div class="card-body p-2 px-3 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-white-50" style="font-size: 0.75rem;">Rata-rata Pendapatan/Hari</span>
                            <div class="fw-bold" style="font-size: 1.1rem;">Rp {{ number_format($averageEarningsPerDay, 0, ',', '.') }}</div>
                        </div>
                        <i class="fa-solid fa-calculator text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart & Details Table -->
<div class="row mb-4">
    <!-- Chart.js Daily Revenues -->
    <div class="col-12 mb-4">
        <div class="card card-premium">
            <div class="card-premium-header">
                <span class="fs-5 fw-bold"><i class="fa-solid fa-chart-bar text-indigo me-2"></i>Grafik Pendapatan per Hari</span>
            </div>
            <div class="card-premium-body">
                <div style="height: 350px; position: relative;">
                    <canvas id="earningsChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Rangkuman Harian Table -->
    <div class="col-lg-4 col-12 mb-4">
        <div class="card card-premium">
            <div class="card-premium-header">
                <span class="fs-5 fw-bold"><i class="fa-solid fa-calendar-day text-indigo me-2"></i>Rangkuman Pendapatan Harian</span>
            </div>
            <div class="card-premium-body">
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-hover table-custom table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th class="text-center">Transaksi</th>
                                <th class="text-end">Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($dailyEarnings as $day)
                                <tr>
                                    <td class="fw-semibold">{{ Carbon\Carbon::parse($day->date)->format('d M Y') }}</td>
                                    <td class="text-center fw-bold">{{ $day->count }}</td>
                                    <td class="text-end fw-bold text-indigo">Rp {{ number_format($day->total, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Tidak ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Details Table -->
    <div class="col-lg-8 col-12 mb-4">
        <div class="card card-premium">
            <div class="card-premium-header">
                <span class="fs-5 fw-bold"><i class="fa-solid fa-list-check text-indigo me-2"></i>Detail Transaksi Periode Terpilih</span>
            </div>
            <div class="card-premium-body">
                <div class="table-responsive">
                    <table class="table table-hover table-custom table-striped datatable align-middle w-100">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Layanan</th>
                                <th>Berat (Qty)</th>
                                <th>Pajak</th>
                                <th>Grand Total</th>
                                <th>Status</th>
                                <th>Kasir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transactions as $t)
                                <tr>
                                    <td>{{ $t->transaction_date->format('d M Y H:i') }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $t->customer->name }}</div>
                                        <small class="text-muted">{{ $t->customer->phone }}</small>
                                    </td>
                                    <td>
                                        @if($t->details->count() > 1)
                                            Multi-Layanan ({{ $t->details->count() }})
                                        @elseif($t->details->count() == 1)
                                            {{ $t->details->first()->service->name ?? '-' }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ number_format($t->details->sum('qty'), 2, ',', '.') }} kg</td>
                                    <td>
                                        Rp {{ number_format($t->tax, 0, ',', '.') }}
                                        <small class="text-muted d-block">({{ (float)$t->tax_rate }}%)</small>
                                    </td>
                                    <td class="fw-bold text-indigo">Rp {{ number_format($t->grand_total, 0, ',', '.') }}</td>
                                    <td>
                                        @if($t->status === 0)
                                            <span class="badge bg-warning text-dark">Baru / Proses</span>
                                        @else
                                            <span class="badge bg-success">Sudah Diambil</span>
                                        @endif
                                    </td>
                                    <td>{{ $t->user->name }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Prepare chart canvas and context
        var ctx = document.getElementById('earningsChart').getContext('2d');
        
        // Pass server-side arrays via PHP encoding
        var chartLabels = {!! json_encode($chartLabels) !!};
        var chartValues = {!! json_encode($chartValues) !!};

        // Create elegant gradient for chart fill
        var purpleGradient = ctx.createLinearGradient(0, 0, 0, 300);
        purpleGradient.addColorStop(0, 'rgba(99, 102, 241, 0.4)');
        purpleGradient.addColorStop(1, 'rgba(99, 102, 241, 0.0)');

        var config = {
            type: 'bar',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Pendapatan Harian (Rp)',
                    data: chartValues,
                    backgroundColor: 'rgba(99, 102, 241, 0.85)',
                    borderColor: 'rgba(99, 102, 241, 1)',
                    borderWidth: 1.5,
                    borderRadius: 6,
                    hoverBackgroundColor: 'rgba(79, 70, 229, 1)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                var value = context.raw;
                                return ' Pendapatan: Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#64748b',
                            font: {
                                family: 'Plus Jakarta Sans',
                                size: 10
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            borderDash: [5, 5],
                            color: '#e2e8f0'
                        },
                        ticks: {
                            color: '#64748b',
                            font: {
                                family: 'Plus Jakarta Sans',
                                size: 10
                            },
                            callback: function(value, index, values) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(value);
                            }
                        }
                    }
                }
            }
        };

        // Render the bar chart
        new Chart(ctx, config);

        // Intercept PDF print button to use the currently selected input dates dynamically
        $('#printPdfBtn').on('click', function(e) {
            e.preventDefault();
            var startDateVal = $('#start_date').val();
            var endDateVal = $('#end_date').val();
            var baseUrl = "{{ route('reports.pdf') }}";
            var url = baseUrl + '?start_date=' + startDateVal + '&end_date=' + endDateVal;
            window.open(url, '_blank');
        });
    });
</script>
@endsection
