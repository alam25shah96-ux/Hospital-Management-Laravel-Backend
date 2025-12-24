<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;   // <-- ADD THIS LINE
use App\Models\Billing;
use App\Models\BillingItem;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
  


public function index()
{
    return Billing::with(['patient', 'doctor', 'items:id,billing_id'])
        ->get();
}


    public function show($id)
    {
        $billing = Billing::with(['items', 'patient:id,name', 'doctor:id,name'])
            ->find($id);

        if (!$billing) {
            return response()->json(['message' => 'Invoice not found'], 404);
        }

        return response()->json($billing, 200);
    }

   
    public function store(Request $request)
    {
        $request->validate([
            'appointment_id' => 'nullable|integer',
            'patient_id'     => 'nullable|integer',
            'doctor_id'      => 'nullable|integer',

            'subtotal'       => 'required|numeric',
            'discount'       => 'required|numeric',
            'tax'            => 'required|numeric',
            'total_amount'   => 'required|numeric',

            'payment_status' => 'required|string',
            'payment_method' => 'required|string',

            'items' => 'required|array|min:1',
            'items.*.item_name' => 'required|string',
            'items.*.quantity'  => 'required|numeric',
            'items.*.price'     => 'required|numeric'
        ]);

        $billing = Billing::create([
            'appointment_id' => $request->appointment_id,
            'patient_id'     => $request->patient_id,
            'doctor_id'      => $request->doctor_id,

            'subtotal'       => $request->subtotal,
            'discount'       => $request->discount,
            'tax'            => $request->tax,
            'total_amount'   => $request->total_amount,

            'payment_status' => $request->payment_status,
            'payment_method' => $request->payment_method,
        ]);

        foreach ($request->items as $item) {
            BillingItem::create([
                'billing_id' => $billing->id,
                'item_name'  => $item['item_name'],
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
            ]);
        }

        return response()->json([
            'message' => 'Invoice created successfully',
            'invoice' => $billing->load(['items'])
        ], 201);
    }

   
    public function update(Request $request, $id)
    {
        $billing = Billing::find($id);

        if (!$billing) {
            return response()->json(['message' => 'Invoice not found'], 404);
        }

        $billing->update($request->all());

        BillingItem::where('billing_id', $id)->delete();

        foreach ($request->items as $item) {
            BillingItem::create([
                'billing_id' => $id,
                'item_name'  => $item['item_name'],
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
            ]);
        }

        return response()->json([
            'message' => 'Invoice updated',
            'invoice' => $billing->load(['items'])
        ], 200);
    }

    
    public function destroy($id)
    {
        $billing = Billing::find($id);

        if (!$billing) {
            return response()->json(['message' => 'Invoice not found'], 404);
        }

        BillingItem::where('billing_id', $id)->delete();
        $billing->delete();

        return response()->json(['message' => 'Invoice deleted successfully'], 200);
    }
}
