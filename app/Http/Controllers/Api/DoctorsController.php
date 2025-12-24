<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;
use Illuminate\Support\Facades\Validator;

class DoctorsController extends Controller
{
   
    
     public function index() {
          return Doctor::all();
     }
     public function index2() {
          return Doctor::all();
     }

   
     public function store(Request $request)
    {
       
        $validator = Validator::make($request->all(), [
            'image'          => 'nullable|file|image|mimes:jpg,jpeg,png',
            'name'           => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'visit_fee'      => 'required|numeric',
            'floor'          => 'nullable|integer',
            'room_no'        => 'nullable|integer',
            'shift'          => 'nullable|string',
            'visit_time'     => 'nullable|string',
            'off_day'        => 'nullable|string',
           
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('doctor_images', 'public');
        }

      
        $doctor = Doctor::create([
            'image'          => $imagePath,
            'name'           => $request->name,
            'specialization' => $request->specialization,
            'visit_fee'      => $request->visit_fee,
            'floor'          => $request->floor,
            'room_no'        => $request->room_no,
            'shift'          => $request->shift,
            'visit_time'     => $request->visit_time,
            'off_day'        => $request->off_day,

        ]);

        return response()->json([
            'message' => 'Doctor created successfully!',
            'doctor'  => $doctor
        ], 201);
    }

   
    public function show(string $id)
    {
       
    }
    public function details($id)
{
    $doctor = Doctor::find($id);

    if (!$doctor) {
        return response()->json([
            'message' => 'Doctor not found'
        ], 404);
    }

    return response()->json($doctor, 200);
}


   
    public function update(Request $request, string $id)
    {
        
    }

 public function destroy($id)
{
    $doctor = Doctor::find($id);

    if (!$doctor) {
        return response()->json([
            'error' => true,
            'message' => 'Doctor not found',
        ], 404);
    }

    
    try {
        if ($doctor->image) {

           
            $path = str_replace(url('/storage') . '/', '', $doctor->image);

            if (\Storage::disk('public')->exists($path)) {
                \Storage::disk('public')->delete($path);
            }
        }
    } catch (\Exception $e) {
        
    }

    $doctor->delete();

    return response()->json([
        'success' => true,
        'message' => 'Doctor deleted successfully',
    ]);
}


}
