<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BillingItem;
use Illuminate\Http\Request;

class BillingItemController extends Controller
{
    
    public function index()
    {
        $items = BillingItem::with([
            'billing.patient:id,name',
            'billing.doctor:id,name'
        ])
        ->orderBy('id', 'desc')
        ->get();

        return response()->json($items);
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'billing_id' => 'required|exists:billings,id',
            'item_name' => 'required|string',
            'item_type' => 'required|in:doctor_fee,lab_test,medicine,other',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric',
        ]);

        $validated['total'] = $validated['quantity'] * $validated['price'];

        $item = BillingItem::create($validated);

        return response()->json($item, 201);
    }

    
    public function show($id)
    {
        $item = BillingItem::with([
            'billing.patient:id,name',
            'billing.doctor:id,name'
        ])->findOrFail($id);

        return response()->json($item);
    }

    
    public function update(Request $request, $id)
    {
        $item = BillingItem::findOrFail($id);

        $validated = $request->validate([
            'item_name' => 'sometimes|string',
            'item_type' => 'sometimes|in:doctor_fee,lab_test,medicine,other',
            'quantity' => 'sometimes|integer|min:1',
            'price' => 'sometimes|numeric',
        ]);

       
        if ($request->has('quantity') || $request->has('price')) {
            $quantity = $request->quantity ?? $item->quantity;
            $price = $request->price ?? $item->price;
            $validated['total'] = $quantity * $price;
        }

        $item->update($validated);

        return response()->json($item);
    }

    
    public function destroy($id)
    {
        BillingItem::destroy($id);

        return response()->json(['message' => 'Deleted Successfully']);
    }
}
