<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nota Pembayaran {{ $transaction->invoice_code }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        .receipt-box {
            max-width: 80mm;
            margin: auto;
            padding: 5px;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 1px dashed #ddd;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0 0 5px 0;
            font-size: 16px;
            font-weight: bold;
        }
        .header p {
            margin: 0;
            font-size: 10px;
            color: #666;
        }
        .info-table {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 2px 0;
            font-size: 11px;
        }
        .info-table td.label {
            color: #666;
            width: 40%;
        }
        .info-table td.val {
            text-align: right;
            font-weight: bold;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .details-table th {
            border-bottom: 1px solid #000;
            border-top: 1px solid #000;
            text-align: left;
            padding: 5px 0;
            font-size: 11px;
        }
        .details-table td {
            padding: 5px 0;
            font-size: 11px;
            border-bottom: 1px dashed #ddd;
        }
        .totals-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .totals-table td {
            padding: 3px 0;
            font-size: 11px;
        }
        .totals-table .grand-total {
            font-size: 13px;
            font-weight: bold;
            border-top: 1px solid #000;
            padding-top: 5px;
        }
        .footer {
            text-align: center;
            margin-top: 25px;
            font-size: 10px;
            color: #666;
            border-top: 1px dashed #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="receipt-box">
        <div class="header">
            <h2>LAUNDRY SUPREMACY</h2>
            <p>Ruko Clean & Fresh, Kav. 12, Jakarta</p>
            <p>Telp: 0812-3456-7890</p>
        </div>

        <table class="info-table">
            <tr>
                <td class="label">No. Antrean</td>
                <td class="val" style="font-size: 14px; color: #4f46e5;">Q-{{ str_pad($transaction->queue_number, 3, '0', STR_PAD_LEFT) }}</td>
            </tr>
            <tr>
                <td class="label">No. Invoice</td>
                <td class="val">{{ $transaction->invoice_code }}</td>
            </tr>
            <tr>
                <td class="label">Pelanggan</td>
                <td class="val">{{ $transaction->customer->name }}</td>
            </tr>
            <tr>
                <td class="label">No. Telepon</td>
                <td class="val">{{ $transaction->customer->phone }}</td>
            </tr>
            <tr>
                <td class="label">Tgl Masuk</td>
                <td class="val">{{ $transaction->transaction_date->format('d M Y H:i') }} WIB</td>
            </tr>
            <tr>
                <td class="label">Estimasi Selesai</td>
                <td class="val">{{ $transaction->estimated_finish_time ? $transaction->estimated_finish_time->format('d M Y H:i') . ' WIB' : '-' }}</td>
            </tr>
            <tr>
                <td class="label">Tgl Pengambilan</td>
                <td class="val">
                    @if($transaction->pickup_date)
                        {{ $transaction->pickup_date->format('d M Y H:i') }} WIB
                    @else
                        -
                    @endif
                </td>
            </tr>
            <tr>
                <td class="label">Operator</td>
                <td class="val">{{ $transaction->user->name }}</td>
            </tr>
            <tr>
                <td class="label">Progres Cucian</td>
                <td class="val" style="text-transform: uppercase;">{{ $transaction->order_status }}</td>
            </tr>
            <tr>
                <td class="label">Status Bayar</td>
                <td class="val" style="text-transform: uppercase;">{{ $transaction->payment_status }} ({{ strtoupper($transaction->payment_type) }})</td>
            </tr>
        </table>

        <table class="details-table">
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th style="text-align: center;">Qty (kg)</th>
                    <th style="text-align: right;">Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaction->details as $detail)
                <tr>
                    <td>{{ $detail->service->name ?? '-' }}</td>
                    <td style="text-align: center;">{{ number_format($detail->qty, 2, ',', '.') }}</td>
                    <td style="text-align: right;">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <table class="totals-table">
            <tr>
                <td>Subtotal</td>
                <td style="text-align: right;">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Pajak PPN ({{ (float)$transaction->tax_rate }}%)</td>
                <td style="text-align: right;">Rp {{ number_format($transaction->tax, 0, ',', '.') }}</td>
            </tr>
            <tr class="grand-total">
                <td>Grand Total</td>
                <td style="text-align: right;">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Total Dibayar</td>
                <td style="text-align: right; color: #16a34a; font-weight: bold;">Rp {{ number_format($transaction->amount_paid, 0, ',', '.') }}</td>
            </tr>
            @if ($transaction->remaining_balance > 0)
                <tr style="color: #dc2626; font-weight: bold;">
                    <td>Sisa Tagihan</td>
                    <td style="text-align: right;">Rp {{ number_format($transaction->remaining_balance, 0, ',', '.') }}</td>
                </tr>
            @else
                <tr style="color: #16a34a; font-weight: bold;">
                    <td>Sisa Tagihan (Lunas)</td>
                    <td style="text-align: right;">Rp 0</td>
                </tr>
            @endif
            @if ($transaction->overpayment_amount > 0)
                <tr style="color: #2563eb; font-weight: bold;">
                    <td>Kelebihan Bayar</td>
                    <td style="text-align: right;">Rp {{ number_format($transaction->overpayment_amount, 0, ',', '.') }}</td>
                </tr>
            @endif
        </table>

        <div class="footer">
            <p>Terima kasih atas kepercayaan Anda!</p>
            <p>Barang yang sudah diambil tidak dapat ditukar kembali.</p>
        </div>
    </div>
</body>
</html>
