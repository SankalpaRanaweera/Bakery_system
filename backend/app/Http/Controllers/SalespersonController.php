<?php

namespace App\Http\Controllers;

use App\Models\Salesperson;
use Illuminate\Http\Request;

class SalespersonController extends Controller
{
    public function index()
    {
        $salespeople = Salesperson::paginate(15);
        return response()->json($salespeople);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_number' => 'required|string|unique:salespeople',
            'phone' => 'required|string',
            'name' => 'required|string',
        ]);

        $salesperson = Salesperson::create($validated);
        return response()->json($salesperson, 201);
    }

    public function show($id)
    {
        $salesperson = Salesperson::with(['customers'])->findOrFail($id);
        return response()->json($salesperson);
    }

    public function update(Request $request, $id)
    {
        $salesperson = Salesperson::findOrFail($id);

        $validated = $request->validate([
            'vehicle_number' => 'sometimes|string|unique:salespeople,vehicle_number,' . $id,
            'phone' => 'sometimes|string',
            'name' => 'sometimes|string',
            'is_active' => 'sometimes|boolean'
        ]);

        $salesperson->update($validated);
        return response()->json($salesperson);
    }

    public function destroy($id)
    {
        $salesperson = Salesperson::findOrFail($id);
        $salesperson->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}