<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Booking;

class BookingController extends Controller
{
   
    // Show room booking page
    public function showRoom($id)
    {
        $room = Room::findOrFail($id); // Get room by ID
        return view('frontend.room_details', ['room' => $room]);
    }

    // Show the booking form (optional)
    public function create()
    {
        return view('frontend.room_details');
    }

      public function service()
    {
        // Example: return a view
        return view('frontend.service');
    }

    // Store booking in DB
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'address' => 'required|string',
            'phone' => 'required|string',
            'email' => 'required|email',
            'arrival' => 'required|date',
            'departure' => 'required|date',
            'adults' => 'required|integer',
            'kids' => 'nullable|integer',
            'payment' => 'required|string',
            'total_amount' => 'required|numeric',
        ]);

        
        // Save to database
        $booking = \App\Models\Booking::create($request->all());

        // Redirect to payment page with total
        return redirect()->route('payment.page', ['total' => $booking->total_amount]);
    }

    // Show payment page
    public function payment(Request $request)
    {
        $total = $request->query('total', 0);
        return view('payment', ['total' => $total]);
    }

    // Show all bookings
     public function showAll()
    {
        $bookings = Booking::all();
        return view('bookings',  ['bookings' => $bookings]); // Pass bookings to blade
    }
    public function delete_book($id)
    {
        $booking = Booking::find($id);

        if (!$booking) {
            return redirect()->back()->with('error', 'Booking not found.');
        }

        $booking->delete();

        return redirect()->back()->with('success', 'Booking deleted successfully.');
    }
    
}
