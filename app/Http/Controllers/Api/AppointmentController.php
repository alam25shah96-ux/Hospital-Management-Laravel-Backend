<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor; 
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['patient', 'doctor'])->get();
        return response()->json($appointments);
    }

    public function show($id)
    {
        $appointment = Appointment::with(['patient', 'doctor'])->find($id);
        if (!$appointment) {
            return response()->json(['message' => 'Not found'], 404);
        }
        return response()->json($appointment);
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'patient_id' => 'required|exists:patients,id',
        'doctor_id' => 'required|exists:doctors,id',
        'appointment_date' => 'required|date',
        'appointment_time' => 'required',
        'fees' => 'required|numeric',
        'status' => 'required|string'
    ]);

    // Convert "12:45 PM" → "12:45:00"
    $data['appointment_time'] = date("H:i:s", strtotime($data['appointment_time']));

    $appointment = Appointment::create($data);

    return response()->json($appointment, 201);
}


    public function update(Request $request, $id)
    {
        $appointment = Appointment::find($id);
        if (!$appointment) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $data = $request->validate([
            'patient_id' => 'sometimes|exists:patients,id',
            'doctor_id' => 'sometimes|exists:doctors,id',
            'appointment_date' => 'sometimes|date',
            'appointment_time' => 'sometimes',
            'fees' => 'sometimes|numeric',
            'status' => 'sometimes|string'
        ]);

        $appointment->update($data);

        return response()->json($appointment);
    }

    public function destroy($id)
    {
        $appointment = Appointment::find($id);
        if (!$appointment) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $appointment->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
}
