<?php

namespace App\Http\Controllers;

use App\Models\BakeryItem;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = BakeryItem::paginate(15);
        return response()->json($items);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category' => 'nullable|string',
            'stock_quantity' => 'nullable|integer|min:0'
        ]);

        $item = BakeryItem::create($validated);
        return response()->json($item, 201);
    }

    public function show($id)
    {
        $item = BakeryItem::findOrFail($id);
        return response()->json($item);
    }

    public function update(Request $request, $id)
    {
        $item = BakeryItem::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:0',
            'category' => 'nullable|string',
            'stock_quantity' => 'sometimes|integer|min:0',
            'is_active' => 'sometimes|boolean'
        ]);

        $item->update($validated);
        return response()->json($item);
    }

    public function destroy($id)
    {
        $item = BakeryItem::findOrFail($id);
        $item->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}