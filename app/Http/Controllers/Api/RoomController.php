<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        return response()->json(Room::orderBy('id','desc')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_number' => 'required|unique:rooms',
            'type' => 'required',
            'bed_capacity' => 'required|numeric',
            'available_beds' => 'required|numeric',
            'price_per_day' => 'required|numeric',
        ]);

        $room = Room::create($request->all());
        return response()->json($room, 201);
    }
}
