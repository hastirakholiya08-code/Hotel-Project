<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
       // Show all rooms
      public function index()
    {
        $rooms = Room::all();   // fetch all rooms
        return view('rooms',['rooms' => $rooms]); // pass to view
    }


      // Store new room
     public function store(Request $request)
    {
        $validated = $request->validate([
            'room_type' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'capacity' => 'required|integer',
            'status' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('rooms', 'public');
        }

        Room::create([
            'type' => $validated['room_type'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'capacity' => $validated['capacity'],
            'status' => $validated['status'],
            'image' => $validated['image'] ?? null,
        ]);

        return redirect()->route('rooms.index')->with('success', 'Room added successfully!');
    }

    
    

    //delete

    public function room_delete($id)
    {
       $room = Room::find($id);
        $room->delete();

         return redirect()->route('rooms.index')->with('success', 'Room Deleted successfully!');
   }

        // Show edit form
    public function room_update($id)
    {
        $room = Room::findOrFail($id);
        return view('update_room', ['room' => $room]);
    }

    // Save update
    public function room_update_save(Request $request, $id)
    {
        $request->validate([
            'type'   => 'required|string|max:255',   // DB column name
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'capacity'    => 'required|integer|min:1',
            'status'      => 'required|string',
            'image'       => 'nullable|image|max:2048'
        ]);

        $room = Room::findOrFail($id);

        $room->type        = $request->type;
        $room->description = $request->description;
        $room->price       = $request->price;
        $room->capacity    = $request->capacity;
        $room->status      = $request->status;

        // Image upload
        if ($request->hasFile('image')) {
            // delete old image
            if ($room->image && file_exists(public_path('storage/'.$room->image))) {
                unlink(public_path('storage/'.$room->image));
            }
            $filename = $request->file('image')->store('rooms', 'public');
            $room->image = $filename;
        }

        $room->save();

        return redirect()->route('rooms.index')->with('success', 'Room updated successfully!');
    }
   

     // ✅ Update only the status
     public function updateStatus(Request $request, Room $room)
    {
        $request->validate([
            'status' => 'required|string'
        ]);

        $room->update([
            'status' => $request->status
        ]);

        return redirect()->route('rooms.index')->with('success', 'Room status updated successfully!');
    }
    

}
