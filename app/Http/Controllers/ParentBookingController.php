<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Hospital;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ParentBookingController extends Controller
{
    /**
     * View Booking History
     */
    public function index()
    {
        $bookings = auth()->user()->bookings()->with(['child', 'hospital', 'schedule.vaccine'])->latest()->get();
        return view('parent.bookings.index', compact('bookings'));
    }

    /**
     * Show Booking Form
     */
    public function create()
    {
        $children = auth()->user()->children;
        $hospitals = Hospital::all();
        $schedules = Schedule::with('vaccine')->get();

        return view('parent.bookings.create', compact('children', 'hospitals', 'schedules'));
    }

    /**
     * Step-by-Step Logic:
     * 1. Validate data ensuring child belongs to parent.
     * 2. Save booking.
     */
    public function store(Request $request)
    {
        $request->validate([
            'child_id' => 'required|exists:children,id',
            'hospital_id' => 'required|exists:hospitals,id',
            'schedule_id' => 'required|exists:schedules,id',
            'booking_date' => 'required|date|after_or_equal:today'
        ]);

        // Ensure child belongs to parent
        $child = auth()->user()->children()->where('id', $request->child_id)->firstOrFail();

        Booking::create([
            'parent_id' => auth()->id(),
            'child_id' => $child->id,
            'hospital_id' => $request->hospital_id,
            'schedule_id' => $request->schedule_id,
            'booking_date' => $request->booking_date,
            'status' => 'pending'
        ]);

        return redirect()->route('parent.bookings.index')->with('success', 'Booking requested successfully. Awaiting admin approval.');
    }
}
