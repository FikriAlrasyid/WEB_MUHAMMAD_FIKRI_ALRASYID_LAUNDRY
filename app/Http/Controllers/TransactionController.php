<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Payment;
use App\Models\LaundryTimeline;
use App\Helpers\LogHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['customer', 'user', 'details.service'])->orderBy('transaction_date', 'desc');

        // 1. Search filter (Invoice ID, customer name, phone, queue)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $parsedId = $search;
                if (preg_match('/laundry-\d{8}-(\d+)/i', $search, $matches)) {
                    $parsedId = intval($matches[1]);
                }

                $q->where('id', 'like', "%{$parsedId}%")
                  ->orWhere('queue_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function($qc) use ($search) {
                      $qc->where('name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        // 2. Order status filter
        if ($request->filled('order_status') && $request->order_status !== 'all') {
            $query->where('order_status', $request->order_status);
        }

        // 3. Payment status filter
        if ($request->filled('payment_status') && $request->payment_status !== 'all') {
            $query->where('payment_status', $request->payment_status);
        }

        // 4. Service filter
        if ($request->filled('service_id') && $request->service_id !== 'all') {
            $query->where('service_id', $request->service_id);
        }

        // 5. Date filter
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('transaction_date', [
                Carbon::parse($request->start_date)->startOfDay(),
                Carbon::parse($request->end_date)->endOfDay()
            ]);
        }

        $transactions = $query->paginate(10);
        $services = Service::orderBy('name', 'asc')->get();

        return view('transactions.index', compact('transactions', 'services'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name', 'asc')->get();
        $services = Service::orderBy('name', 'asc')->get();
        $taxEnabled = \App\Models\Setting::get('tax_enabled', '1') === '1';
        $taxRate = floatval(\App\Models\Setting::get('tax_rate', '11'));

        return view('transactions.create', compact('customers', 'services', 'taxEnabled', 'taxRate'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'services' => 'required|array|min:1',
            'services.*.id' => 'required|exists:services,id',
            'services.*.qty' => 'required|numeric|min:0.01',
            'payment_type' => 'required|in:prepaid,postpaid',
            'amount_paid' => 'required_if:payment_type,prepaid|numeric|min:0',
            'payment_method' => 'nullable|string|max:50',
            'estimated_finish_time' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string',
        ]);

        // Fetch active tax settings
        $taxEnabled = \App\Models\Setting::get('tax_enabled', '1') === '1';
        $taxRate = $taxEnabled ? floatval(\App\Models\Setting::get('tax_rate', '11')) : 0.0;

        // Calculate Subtotal and Prepare Detail Array
        $subtotal = 0;
        $detailsData = [];
        foreach ($request->services as $srv) {
            $service = Service::findOrFail($srv['id']);
            $qty = floatval($srv['qty']);
            $itemSub = $service->price * $qty;
            $subtotal += $itemSub;
            
            $detailsData[] = [
                'service_id' => $service->id,
                'qty' => $qty,
                'price' => $service->price,
                'subtotal' => $itemSub,
            ];
        }

        $tax = ($taxRate / 100) * $subtotal;
        $grandTotal = $subtotal + $tax;

        // Daily Queue number will be calculated inside transaction

        // Payment status & amount
        $amountPaidInput = floatval($request->amount_paid);
        $amountPaid = 0.00;
        $overpayment = 0.00;
        $paymentStatus = 'unpaid';

        if ($request->payment_type === 'prepaid') {
            $amountPaid = $amountPaidInput;
            if ($amountPaid >= $grandTotal) {
                $paymentStatus = 'paid';
                $overpayment = $amountPaid - $grandTotal;
                $amountPaid = $grandTotal; // Cap amount_paid to grand_total inside transaction, rest is overpayment
            } elseif ($amountPaid > 0) {
                $paymentStatus = 'partial';
            }
        }

        // Create transaction using DB transaction to ensure consistency
        $transaction = DB::transaction(function() use ($request, $detailsData, $subtotal, $tax, $grandTotal, $taxRate, $paymentStatus, $amountPaid, $overpayment) {
            // Calculate queue number inside atomic transaction
            $todayCount = Transaction::whereDate('transaction_date', Carbon::today())->lockForUpdate()->count();
            $queueNumber = $todayCount + 1;

            $t = Transaction::create([
                'customer_id' => $request->customer_id,
                'user_id' => Auth::id(),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'grand_total' => $grandTotal,
                'tax_rate' => $taxRate,
                'status' => 0, // default proses
                'transaction_date' => Carbon::now(),
                'pickup_date' => null,
                'payment_type' => $request->payment_type,
                'payment_status' => $paymentStatus,
                'order_status' => 'waiting',
                'amount_paid' => $amountPaid,
                'overpayment_amount' => $overpayment,
                'queue_number' => $queueNumber,
                'estimated_finish_time' => Carbon::parse($request->estimated_finish_time),
            ]);

            // Save details
            foreach ($detailsData as $d) {
                \App\Models\TransactionDetail::create([
                    'transaction_id' => $t->id,
                    'service_id' => $d['service_id'],
                    'qty' => $d['qty'],
                    'price' => $d['price'],
                    'subtotal' => $d['subtotal'],
                ]);
            }

            // Save first payment record if amount was paid
            if ($request->payment_type === 'prepaid' && $request->amount_paid > 0) {
                Payment::create([
                    'transaction_id' => $t->id,
                    'amount' => $request->amount_paid,
                    'payment_method' => $request->payment_method ?? 'Cash',
                    'payment_date' => Carbon::now(),
                    'user_id' => Auth::id(),
                    'notes' => 'Pembayaran awal (Prepaid)',
                ]);
            }

            // Create first timeline event
            LaundryTimeline::create([
                'transaction_id' => $t->id,
                'status' => 'waiting',
                'previous_status' => null,
                'user_id' => Auth::id(),
                'notes' => 'Transaksi dibuat. Menunggu proses pengerjaan. ' . ($request->notes ? '(' . $request->notes . ')' : ''),
            ]);

            return $t;
        });

        // Audit log
        LogHelper::write('create', 'transactions', $transaction->id, 'Membuat transaksi #' . $transaction->id . ' (Antrean Q-' . str_pad($transaction->queue_number, 3, '0', STR_PAD_LEFT) . ')');

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dibuat!');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['customer', 'details.service', 'user', 'payments.user', 'timelines.user']);
        return view('transactions.show', compact('transaction'));
    }

    public function updateStatus(Request $request, Transaction $transaction)
    {
        $request->validate([
            'order_status' => 'required|in:waiting,processing,washing,drying,ironing,packing,finished,picked_up,cancelled',
            'notes' => 'nullable|string',
        ]);

        $oldStatus = $transaction->order_status;
        $newStatus = $request->order_status;

        if ($oldStatus === $newStatus) {
            return redirect()->back()->with('error', 'Status cucian sudah sama.');
        }

        // Validation check flag
        $pickupError = false;

        // Update database
        DB::transaction(function() use ($transaction, $newStatus, $oldStatus, $request, &$pickupError) {
            $lockedTransaction = Transaction::where('id', $transaction->id)->lockForUpdate()->first();

            // Validate pickup readiness inside the locked context
            if ($newStatus === 'picked_up') {
                if ($lockedTransaction->payment_status !== 'paid') {
                    $pickupError = true;
                    return; // exit transaction
                }
                $lockedTransaction->pickup_date = Carbon::now();
                $lockedTransaction->status = 1; // sync old column
            }

            $lockedTransaction->order_status = $newStatus;
            $lockedTransaction->save();

            LaundryTimeline::create([
                'transaction_id' => $lockedTransaction->id,
                'status' => $newStatus,
                'previous_status' => $oldStatus,
                'user_id' => Auth::id(),
                'notes' => $request->notes ?? 'Status pengerjaan diubah menjadi ' . strtoupper($newStatus),
            ]);
        });

        if ($pickupError) {
            return redirect()->back()->with('error', 'Pembayaran belum lunas. Selesaikan pelunasan terlebih dahulu sebelum barang diambil.');
        }

        // Audit Log
        LogHelper::write('status_change', 'transactions', $transaction->id, 'Mengubah status transaksi #' . $transaction->id . ' dari ' . $oldStatus . ' ke ' . $newStatus);

        return redirect()->back()->with('success', 'Status cucian berhasil diperbarui!');
    }

    public function addPayment(Request $request, Transaction $transaction)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $amountPaidNew = floatval($request->amount);

        if ($transaction->payment_status === 'paid' && $transaction->overpayment_amount === 0.00) {
            return redirect()->back()->with('error', 'Transaksi ini sudah lunas.');
        }

        DB::transaction(function() use ($transaction, $amountPaidNew, $request) {
            $lockedTransaction = Transaction::where('id', $transaction->id)->lockForUpdate()->first();

            // Create payment history entry
            Payment::create([
                'transaction_id' => $lockedTransaction->id,
                'amount' => $amountPaidNew,
                'payment_method' => $request->payment_method,
                'payment_date' => Carbon::now(),
                'user_id' => Auth::id(),
                'notes' => $request->notes ?? 'Pembayaran tambahan',
            ]);

            // Recalculate transaction totals
            // Calculate total from payments table (this already includes the newly created payment above)
            $totalAmountPaid = Payment::where('transaction_id', $lockedTransaction->id)->sum('amount');
            
            if ($totalAmountPaid >= $lockedTransaction->grand_total) {
                $lockedTransaction->payment_status = 'paid';
                $lockedTransaction->overpayment_amount = $totalAmountPaid - $lockedTransaction->grand_total;
                $lockedTransaction->amount_paid = $lockedTransaction->grand_total;
            } else {
                $lockedTransaction->payment_status = 'partial';
                $lockedTransaction->amount_paid = $totalAmountPaid;
                $lockedTransaction->overpayment_amount = 0.00;
            }

            $lockedTransaction->save();
        });

        // Audit log
        LogHelper::write('payment', 'transactions', $transaction->id, 'Menerima pembayaran baru sebesar Rp ' . number_format($amountPaidNew, 0, ',', '.') . ' untuk transaksi #' . $transaction->id);

        return redirect()->back()->with('success', 'Pembayaran berhasil dicatat!');
    }

    public function receipt(Transaction $transaction)
    {
        $transaction->load(['customer', 'details.service', 'user', 'payments']);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('transactions.receipt', compact('transaction'));
        return $pdf->stream("receipt-{$transaction->id}.pdf");
    }
}
