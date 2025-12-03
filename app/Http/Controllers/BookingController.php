<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::all(); // Assuming Booking model exists

        return view('bookings', compact('bookings'));
    }

    public function confirmBooking($id)
    {
        $booking = Booking::find($id);

        if ($booking) {
            $booking->status = 1; // Assuming 1 represents confirmed status
            $booking->save();

            return redirect()->back()->with('msg', 'Booking Successfully Confirmed');
        }

        return redirect()->back()->with('error', 'Booking not found');
    }

    public function cancelBooking($id)
    {
        $booking = Booking::find($id);

        if ($booking) {
            $booking->status = 2; // Assuming 2 represents cancelled status
            $booking->save();

            return redirect()->back()->with('msg', 'Booking Successfully Cancelled');
        }

        return redirect()->back()->with('error', 'Booking not found');
    }

    public function logout(Request $request)
    {
    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect('/login');
    }
}