<?php

namespace App\Http\Controllers;

use App\Models\DailyDelivery;
use App\Models\BakeryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeliveryController extends Controller
{
    public function index(Request $request)
    {
        $query = DailyDelivery::with(['customer', 'item']);

        if ($request->has('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->has('date')) {
            $query->where('date', $request->date);
        }

        $deliveries = $query->orderBy('date', 'desc')->paginate(15);
        return response()->json($deliveries);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'date' => 'required|date',
            'items' => 'required|array',
            'items.*.item_id' => 'required|exists:bakery_items,id',
            'items.*.quantity_delivered' => 'required|integer|min:1',
            'items.*.quantity_returned' => 'nullable|integer|min:0'
        ]);

        DB::beginTransaction();
        try {
            $deliveries = [];

            foreach ($validated['items'] as $itemData) {
                $item = BakeryItem::find($itemData['item_id']);
                
                $delivery = DailyDelivery::create([
                    'customer_id' => $validated['customer_id'],
                    'date' => $validated['date'],
                    'item_id' => $itemData['item_id'],
                    'quantity_delivered' => $itemData['quantity_delivered'],
                    'quantity_returned' => $itemData['quantity_returned'] ?? 0,
                    'unit_price' => $item->price
                ]);

                $deliveries[] = $delivery->load(['customer', 'item']);
            }

            DB::commit();
            return response()->json($deliveries, 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}