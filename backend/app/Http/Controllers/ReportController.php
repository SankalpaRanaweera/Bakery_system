<?php

namespace App\Http\Controllers;

use App\Models\DailyAssignment;
use App\Models\Bill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function dailySalesReport(Request $request)
    {
        $date = $request->input('date', now()->format('Y-m-d'));

        $salesData = DailyAssignment::with(['salesperson', 'item'])
            ->where('date', $date)
            ->get()
            ->groupBy('salesperson_id');

        $report = [];
        foreach ($salesData as $salespersonId => $assignments) {
            $salesperson = $assignments->first()->salesperson;
            $totalRevenue = $assignments->sum('revenue');
            
            $report[] = [
                'salesperson' => $salesperson,
                'total_revenue' => $totalRevenue
            ];
        }

        return response()->json([
            'date' => $date,
            'report' => $report,
            'overall_revenue' => collect($report)->sum('total_revenue')
        ]);
    }

    public function unpaidDebtsReport()
    {
        $unpaidBills = Bill::with(['customer.salesperson'])
            ->where('payment_status', '!=', 'OK')
            ->where('outstanding_balance', '>', 0)
            ->orderBy('outstanding_balance', 'desc')
            ->get();

        $totalUnpaid = $unpaidBills->sum('outstanding_balance');

        return response()->json([
            'total_unpaid' => $totalUnpaid,
            'unpaid_bills' => $unpaidBills,
        ]);
    }
}