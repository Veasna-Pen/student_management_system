<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;

class RoomController extends Controller
{

   // CRUD operations, C = Ceate, R = Read, U = Update, D = Delete

    public function index()
    {
        $rooms = Room::latest()->get();
        // x = 10;
        // x = [room1, room2, room3];

        return view('rooms.index', compact('rooms'));
    }


    // Show form to create a new room
    public function create()
    {
        return view('rooms.create');
    }

    // Store a new room in the database
    public function store(Request $request)
    {
        // User must fill in all the data
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'floor' => 'required|integer',
            'capacity' => 'required|integer',
        ]);

        // Save the new room to the database
        Room::create($request->all());

        return redirect('rooms')->with('success', 'Room created successfully.');
    }

    // Show form to edit an existing room
    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'));
    }


    // Update an existing room in the database
    public function update(Request $request, $id){
        $room = Room::findOrFail($id);

         $request->validate([
            'name' => 'required',
            'description' => 'required',
            'floor' => 'required|integer',
            'capacity' => 'required|integer',
        ]);

        $room->update($request->all());

        return redirect('rooms')->with('success', 'Room updated successfully.');
    }

    // Delete a room from the database
    public function deleteRoom($id){
        $room = Room::findOrFail($id);
        $room->delete();

        return redirect('rooms')->with('success', 'Room deleted successfully.');
    }
}
