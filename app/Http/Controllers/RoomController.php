<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Models\Room;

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
}
