<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan ({{ $startDate }} - {{ $endDate }})</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0 0 5px 0;
            font-size: 20px;
            color: #0f172a;
            text-transform: uppercase;
        }
        .header p {
            margin: 0;
            font-size: 12px;
            color: #64748b;
        }
        .period {
            font-weight: bold;
            color: #4f46e5;
        }
        .summary-boxes {
            width: 100%;
            margin-bottom: 25px;
        }
        .summary-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 12px;
            text-align: center;
        }
        .summary-box h3 {
            margin: 0 0 5px 0;
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .summary-box p {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
        }
        .section-title {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 10px;
            margin-top: 20px;
            border-left: 3px solid #4f46e5;
            padding-left: 8px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .data-table th {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 9px;
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: left;
        }
        .data-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            font-size: 9.5px;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .badge {
            display: inline-block;
            padding: 2px 4px;
            font-size: 8px;
            font-weight: bold;
            border-radius: 3px;
        }
        .badge-success {
            background-color: #d1fae5;
            color: #065f46;
        }
        .badge-warning {
            background-color: #fef3c7;
            color: #92400e;
        }
        .footer-note {
            text-align: right;
            margin-top: 40px;
            font-size: 10px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laundry Supremacy</h1>
        <p>Laporan Penjualan & Pendapatan Harian</p>
        <p>Periode: <span class="period">{{ $startDate }} s.d. {{ $endDate }}</span></p>
    </div>

    <!-- Summary Statistics -->
    <table class="summary-boxes" style="border-collapse: separate; border-spacing: 8px; width: 100%;">
        <tr>
            <td width="33%">
                <div class="summary-box" style="border-color: #6366f1; background-color: #f8fafc;">
                    <h3>Total Pendapatan</h3>
                    <p style="color: #4f46e5;">Rp {{ number_format($totalEarnings, 0, ',', '.') }}</p>
                </div>
            </td>
            <td width="33%">
                <div class="summary-box" style="border-color: #ef4444; background-color: #fef2f2;">
                    <h3 style="color: #b91c1c;">Total Pengeluaran</h3>
                    <p style="color: #b91c1c;">Rp {{ number_format($expensesTotal, 0, ',', '.') }}</p>
                </div>
            </td>
            <td width="33%">
                <div class="summary-box" style="border-color: #10b981; background-color: #f0fdf4;">
                    <h3 style="color: #047857;">Laba Bersih</h3>
                    <p style="color: #047857;">Rp {{ number_format($netProfit, 0, ',', '.') }}</p>
                </div>
            </td>
        </tr>
        <tr>
            <td width="50%" colspan="1">
                <div class="summary-box" style="border-color: #e2e8f0; background-color: #f8fafc;">
                    <h3>Total Transaksi</h3>
                    <p>{{ $totalTransactions }} Transaksi</p>
                </div>
            </td>
            <td width="50%" colspan="2">
                <div class="summary-box" style="border-color: #38bdf8; background-color: #f0f9ff;">
                    <h3 style="color: #0369a1;">Rata-rata Pendapatan / Hari</h3>
                    <p style="color: #0369a1;">Rp {{ number_format($averageEarningsPerDay, 0, ',', '.') }}</p>
                </div>
            </td>
        </tr>
    </table>

    <!-- Daily Revenue Summary -->
    <div class="section-title">Ringkasan Pendapatan Harian</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th class="text-center" style="width: 25%;">Jumlah Transaksi</th>
                <th class="text-right" style="width: 35%;">Pendapatan Harian</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dailyEarnings as $day)
                <tr>
                    <td>{{ Carbon\Carbon::parse($day->date)->format('d M Y') }}</td>
                    <td class="text-center">{{ $day->count }}</td>
                    <td class="text-right fw-bold" style="color: #4f46e5; font-weight: bold;">Rp {{ number_format($day->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">Tidak ada data untuk periode ini</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="page-break-before: always;"></div>

    <!-- Transaction Details List -->
    <div class="section-title" style="margin-top: 0;">Rincian Transaksi Penjualan</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Tgl Masuk</th>
                <th>Pelanggan</th>
                <th>Layanan</th>
                <th>Qty</th>
                <th class="text-right">Pajak (PPN)</th>
                <th class="text-right">Grand Total</th>
                <th class="text-center">Status</th>
                <th>Kasir</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $t)
                <tr>
                    <td>{{ $t->transaction_date->format('d/m/Y H:i') }}</td>
                    <td>
                        <strong>{{ $t->customer->name }}</strong><br>
                        <span style="font-size: 8px; color: #666;">{{ $t->customer->phone }}</span>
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
                    <td class="text-right">
                        Rp {{ number_format($t->tax, 0, ',', '.') }}
                        <span style="font-size: 8px; color: #666; display: block;">({{ (float)$t->tax_rate }}%)</span>
                    </td>
                    <td class="text-right" style="font-weight: bold;">Rp {{ number_format($t->grand_total, 0, ',', '.') }}</td>
                    <td class="text-center">
                        @if($t->status === 0)
                            <span class="badge badge-warning">Proses</span>
                        @else
                            <span class="badge badge-success">Selesai</span>
                        @endif
                    </td>
                    <td>{{ $t->user->name }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">Tidak ada data transaksi</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer-note">
        Dicetak pada: {{ date('d F Y H:i:s') }} WIB &bull; Laundry Supremacy
    </div>
</body>
</html>
