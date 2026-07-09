<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    private function getReportData(Request $request)
    {
        $startDateInput = $request->input('start_date');
        $endDateInput = $request->input('end_date');

        if ($startDateInput) {
            $startDate = Carbon::parse($startDateInput)->startOfDay();
        } else {
            $startDate = Carbon::now()->startOfMonth()->startOfDay();
        }

        if ($endDateInput) {
            $endDate = Carbon::parse($endDateInput)->endOfDay();
        } else {
            $endDate = Carbon::now()->endOfMonth()->endOfDay();
        }

        $transactions = Transaction::with(['customer', 'details.service', 'user'])
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->where('order_status', '!=', 'cancelled')
            ->orderBy('transaction_date', 'asc')
            ->get();

        $totalEarnings = $transactions->sum('grand_total');
        $totalTransactions = $transactions->count();

        // Calculate active/elapsed days to prevent dilution of average earnings by future days in the range
        $today = Carbon::now()->startOfDay();
        $effectiveEndDate = $endDate->gt($today) ? $today : $endDate->copy()->startOfDay();
        if ($effectiveEndDate->lt($startDate)) {
            $effectiveEndDate = $startDate->copy()->startOfDay();
        }
        $totalDays = (int) $startDate->diffInDays($effectiveEndDate) + 1;

        $averageEarningsPerDay = $totalEarnings / ($totalDays > 0 ? $totalDays : 1);

        $dailyEarnings = Transaction::whereBetween('transaction_date', [$startDate, $endDate])
            ->where('order_status', '!=', 'cancelled')
            ->select(DB::raw('DATE(transaction_date) as date'), DB::raw('COUNT(id) as count'), DB::raw('SUM(grand_total) as total'))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $expensesTotal = \App\Models\Expense::whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])->sum('amount');
        $netProfit = $totalEarnings - $expensesTotal;

        return compact(
            'startDate', 'endDate', 'transactions', 'totalEarnings', 
            'totalTransactions', 'averageEarningsPerDay', 'dailyEarnings', 
            'expensesTotal', 'netProfit'
        );
    }

    public function index(Request $request)
    {
        $data = $this->getReportData($request);
        extract($data);

        // Prepare labels (dates) and data (amounts) for Chart.js
        $chartLabels = [];
        $chartValues = [];

        // Build a continuous range of dates to display nicely on the chart, filling days with 0 earnings if empty
        $tempDate = $startDate->copy();
        while ($tempDate->lte($endDate)) {
            $formattedDate = $tempDate->format('Y-m-d');
            $chartLabels[] = $tempDate->format('d M Y');
            
            // Find if there is data for this date
            $dayData = $dailyEarnings->firstWhere('date', $formattedDate);
            $chartValues[] = $dayData ? (float) $dayData->total : 0.0;

            $tempDate->addDay();
        }

        return view('reports.index', [
            'transactions' => $transactions,
            'totalEarnings' => $totalEarnings,
            'totalTransactions' => $totalTransactions,
            'averageEarningsPerDay' => $averageEarningsPerDay,
            'dailyEarnings' => $dailyEarnings->sortByDesc('date'), // sort descending for the table display
            'chartLabels' => $chartLabels,
            'chartValues' => $chartValues,
            'startDate' => $startDate->format('Y-m-d'),
            'endDate' => $endDate->format('Y-m-d'),
            'expensesTotal' => $expensesTotal,
            'netProfit' => $netProfit,
        ]);
    }

    public function pdf(Request $request)
    {
        $data = $this->getReportData($request);
        extract($data);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf', [
            'transactions' => $transactions,
            'totalEarnings' => $totalEarnings,
            'totalTransactions' => $totalTransactions,
            'averageEarningsPerDay' => $averageEarningsPerDay,
            'dailyEarnings' => $dailyEarnings->sortByDesc('date'),
            'startDate' => $startDate->format('d M Y'),
            'endDate' => $endDate->format('d M Y'),
            'expensesTotal' => $expensesTotal,
            'netProfit' => $netProfit,
        ]);

        return $pdf->stream("laporan-penjualan-{$startDate->format('Ymd')}-{$endDate->format('Ymd')}.pdf");
    }
}
