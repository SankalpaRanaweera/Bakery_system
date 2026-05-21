<?php

namespace App\Http\Controllers;

use App\Models\DailyAssignment;
use App\Models\BakeryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $query = DailyAssignment::with(['salesperson', 'item']);

        if ($request->has('salesperson_id')) {
            $query->where('salesperson_id', $request->salesperson_id);
        }

        if ($request->has('date')) {
            $query->where('date', $request->date);
        }

        $assignments = $query->orderBy('date', 'desc')->paginate(15);
        return response()->json($assignments);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'salesperson_id' => 'required|exists:salespeople,id',
            'date' => 'required|date',
            'items' => 'required|array',
            'items.*.item_id' => 'required|exists:bakery_items,id',
            'items.*.quantity_assigned' => 'required|integer|min:1'
        ]);

        DB::beginTransaction();
        try {
            $assignments = [];

            foreach ($validated['items'] as $itemData) {
                $assignment = DailyAssignment::updateOrCreate(
                    [
                        'salesperson_id' => $validated['salesperson_id'],
                        'date' => $validated['date'],
                        'item_id' => $itemData['item_id']
                    ],
                    [
                        'quantity_assigned' => $itemData['quantity_assigned']
                    ]
                );

                $assignments[] = $assignment->load(['salesperson', 'item']);
            }

            DB::commit();
            return response()->json($assignments, 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $assignment = DailyAssignment::findOrFail($id);

        $validated = $request->validate([
            'quantity_returned' => 'required|integer|min:0',
        ]);

        if ($validated['quantity_returned'] > $assignment->quantity_assigned) {
            return response()->json([
                'error' => 'Returned quantity cannot exceed assigned quantity'
            ], 422);
        }

        $assignment->update($validated);
        return response()->json($assignment->load(['salesperson', 'item']));
    }

    public function getDailyReport($salespersonId, $date)
    {
        $assignments = DailyAssignment::with('item')
            ->where('salesperson_id', $salespersonId)
            ->where('date', $date)
            ->get();

        $totalRevenue = $assignments->sum('revenue');

        return response()->json([
            'assignments' => $assignments,
            'total_revenue' => $totalRevenue
        ]);
    }
}