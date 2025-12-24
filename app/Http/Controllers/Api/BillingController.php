<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;  
use App\Models\Billing;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\BillingItem;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    
     public function index()
{
    $billings = Billing::with([
        'appointment.patient:id,name',
        'appointment.doctor:id,name',
    ])->orderBy('id', 'DESC')->get();

    return response()->json($billings);
}



    
    public function store(Request $request)
{
    $request->validate([
        'appointment_id' => 'nullable|exists:appointments,id',
        'patient_id' => 'nullable|exists:patients,id',
        'doctor_id' => 'nullable|exists:doctors,id',

        'subtotal' => 'required|numeric',

        'discount' => 'nullable|numeric',
        'tax' => 'nullable|numeric',

        'payment_status' => 'nullable|in:pending,paid,cancelled',
        'payment_method' => 'required|in:cash,card,mobile_banking',
    ]);

    $subtotal = $request->subtotal;
    $discount = $request->discount ?? 0;
    $tax = $request->tax ?? 0;

    $total = $subtotal - $discount + $tax;

    $billing = Billing::create([
        'appointment_id' => $request->appointment_id,
        'patient_id' => $request->patient_id,
        'doctor_id' => $request->doctor_id,

        'subtotal' => $subtotal,
        'discount' => $discount,
        'tax'      => $tax,

        'total_amount' => $total,

        'payment_status' => $request->payment_status,
        'payment_method' => $request->payment_method,
    ]);

    return response()->json($billing, 201);
}

    // GET single bill
//    public function show($id)
// {
//     $billing = Billing::with([
//         'patient',
//         'doctor',
//         'appointment.patient',
//         'appointment.doctor',
//         'items'
//     ])->findOrFail($id);

//     return response()->json($billing);
// }

public function show($id)
{
    $billing = Billing::with(['patient', 'doctor', 'items'])
        ->findOrFail($id);

    return response()->json($billing);
}



    // UPDATE billing
    public function update(Request $request, $id)
    {
        $billing = Billing::findOrFail($id);

        $billing->update($request->all());

        return response()->json($billing);
    }

    // DELETE bill
    public function destroy($id)
    {
        Billing::destroy($id);

        return response()->json(['message' => 'Deleted']);
    }
}
