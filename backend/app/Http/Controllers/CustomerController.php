<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::with('salesperson');

        if ($request->has('salesperson_id')) {
            $query->where('salesperson_id', $request->salesperson_id);
        }

        $customers = $query->paginate(15);
        return response()->json($customers);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'salesperson_id' => 'required|exists:salespeople,id',
            'name' => 'required|string',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'location' => 'nullable|string'
        ]);

        $customer = Customer::create($validated);
        return response()->json($customer->load('salesperson'), 201);
    }

    public function show($id)
    {
        $customer = Customer::with(['salesperson', 'bills'])->findOrFail($id);
        return response()->json($customer);
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'location' => 'nullable|string',
            'is_active' => 'sometimes|boolean'
        ]);

        $customer->update($validated);
        return response()->json($customer->load('salesperson'));
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
