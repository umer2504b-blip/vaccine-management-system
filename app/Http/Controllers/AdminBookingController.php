<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class AdminBookingController extends Controller
{
    /**
     * Step-by-Step Logic:
     * 1. Retrieve all bookings with the related models (child, hospital, schedule, parent).
     * 2. Return into the bookings index view to allow admin approvals/rejections.
     */
    public function index()
    {
        $bookings = Booking::with(['child', 'hospital', 'schedule.vaccine', 'parent'])->latest()->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * Step-by-Step Logic:
     * 1. Validate the requested status from the dropdown.
     * 2. Update the booking status.
     * 3. Redirect back.
     */
    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,completed,rejected'
        ]);

        $booking->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Booking status updated to ' . $request->status);
    }
}
