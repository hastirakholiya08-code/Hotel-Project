<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;


class HomeController extends Controller
{
    // Home page - show simple booking form or rooms grid
   public function index()
    {
        $rooms = Room::all();
    

        $defaultRoomId = $rooms->first() ? $rooms->first()->id : 0;

        return view('frontend.index', [
            'rooms' => $rooms,
         
            'defaultRoomId' => $defaultRoomId
        ]);
    }

    // Room details page
    public function room_details($id)
    {
        $room = Room::findOrFail($id);
        return view('frontend.room_details', ['room' => $room]);
    }
}
