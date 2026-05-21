<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\DailyDelivery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BillController extends Controller
{
    public function index(Request $request)
    {
        $query = Bill::with('customer');

        if ($request->has('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $bills = $query->orderBy('date', 'desc')->paginate(15);
        return response()->json($bills);
    }

    public function generateBill(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'date' => 'required|date'
        ]);

        DB::beginTransaction();
        try {
            $deliveries = DailyDelivery::where('customer_id', $validated['customer_id'])
                ->where('date', $validated['date'])
                ->with('item')
                ->get();

            if ($deliveries->isEmpty()) {
                return response()->json(['error' => 'No deliveries found'], 404);
            }

            $totalAmount = $deliveries->sum('total_amount');

            $bill = Bill::where('customer_id', $validated['customer_id'])
                ->where('date', $validated['date'])
                ->first();

            if ($bill) {
                $bill->update([
                    'total_amount' => $totalAmount,
                    'outstanding_balance' => $totalAmount - $bill->paid_amount
                ]);
            } else {
                $bill = Bill::create([
                    'customer_id' => $validated['customer_id'],
                    'date' => $validated['date'],
                    'total_amount' => $totalAmount,
                    'outstanding_balance' => $totalAmount
                ]);
            }

            DB::commit();

            return response()->json([
                'bill' => $bill->load('customer'),
                'deliveries' => $deliveries
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        $bill = Bill::with(['customer'])->findOrFail($id);
        
        $deliveries = DailyDelivery::where('customer_id', $bill->customer_id)
            ->where('date', $bill->date)
            ->with('item')
            ->get();

        return response()->json([
            'bill' => $bill,
            'deliveries' => $deliveries
        ]);
    }

    public function updatePayment(Request $request, $id)
    {
        $bill = Bill::findOrFail($id);

        $validated = $request->validate([
            'paid_amount' => 'required|numeric|min:0'
        ]);

        $paidAmount = $validated['paid_amount'];

        if ($paidAmount > $bill->total_amount) {
            return response()->json(['error' => 'Amount exceeds total'], 422);
        }

        $bill->paid_amount = $paidAmount;
        $bill->save();

        return response()->json($bill->load('customer'));
    }

    public function print($id)
    {
        $bill = Bill::with(['customer.salesperson'])->findOrFail($id);
        
        $deliveries = DailyDelivery::where('customer_id', $bill->customer_id)
            ->where('date', $bill->date)
            ->with('item')
            ->get();

        // Generate thermal print data
        $thermalData = [];
        $thermalData[] = ['type' => 'text', 'value' => 'BAKERY SALES RECEIPT', 'align' => 'center', 'style' => 'bold'];
        $thermalData[] = ['type' => 'text', 'value' => str_repeat('-', 32), 'align' => 'center'];
        $thermalData[] = ['type' => 'text', 'value' => "Customer: {$bill->customer->name}"];
        $thermalData[] = ['type' => 'text', 'value' => "Date: {$bill->date->format('Y-m-d')}"];
        $thermalData[] = ['type' => 'text', 'value' => "Bill #: {$bill->id}"];
        $thermalData[] = ['type' => 'text', 'value' => str_repeat('-', 32), 'align' => 'center'];
        
        foreach ($deliveries as $delivery) {
            $qty = $delivery->quantity_delivered - $delivery->quantity_returned;
            $thermalData[] = ['type' => 'text', 'value' => "{$delivery->item->name} x{$qty} = Rs.{$delivery->total_amount}"];
        }
        
        $thermalData[] = ['type' => 'text', 'value' => str_repeat('-', 32), 'align' => 'center'];
        $thermalData[] = ['type' => 'text', 'value' => "Total: Rs. {$bill->total_amount}", 'style' => 'bold'];
        $thermalData[] = ['type' => 'text', 'value' => "Paid: Rs. {$bill->paid_amount}"];
        $thermalData[] = ['type' => 'text', 'value' => "Balance: Rs. {$bill->outstanding_balance}", 'style' => 'bold'];
        $thermalData[] = ['type' => 'feed', 'value' => '3'];
        $thermalData[] = ['type' => 'cut'];

        return response()->json([
            'bill' => $bill,
            'deliveries' => $deliveries,
            'thermal_data' => $thermalData
        ]);
    }
}