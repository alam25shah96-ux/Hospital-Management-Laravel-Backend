<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use Illuminate\Http\Request;

class AdmissionController extends Controller
{
    public function index()
{
    $admissions = Admission::with(['patient', 'doctor', 'room'])->get();
    return response()->json($admissions);
}


    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'room_id' => 'required|exists:rooms,id',
            'admission_date' => 'required|date',
            'status' => 'required|in:active,discharged',
            'reason' => 'nullable|string',
        ]);

        $admission = Admission::create($request->all());

        return response()->json([
            'message' => 'Admission created successfully',
            'data' => $admission
        ], 201);
    }

    public function show($id)
    {
        return Admission::with(['patient', 'room'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $admission = Admission::findOrFail($id);
        $admission->update($request->all());

        return response()->json([
            'message' => 'Admission updated',
            'data' => $admission
        ]);
    }

    public function destroy($id)
    {
        Admission::destroy($id);

        return response()->json(['message' => 'Admission deleted']);
    }
}
