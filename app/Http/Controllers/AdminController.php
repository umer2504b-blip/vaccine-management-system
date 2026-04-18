<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\Vaccine;
use App\Models\Booking;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Step-by-Step Logic:
     * 1. Count total children, vaccines, and bookings to show on the dashboard.
     * 2. Retrieve recent bookings for quick view.
     * 3. Pass the data to the admin dashboard Blade view.
     */
    public function dashboard()
    {
        $stats = [
            'total_children' => Child::count(),
            'total_vaccines' => Vaccine::count(),
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
        ];

        $recentBookings = Booking::with(['child', 'hospital', 'schedule.vaccine'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentBookings'));
    }

    /**
     * Step-by-Step Logic:
     * 1. Retrieve all children with their Parent relation.
     * 2. Pass this collection to the child-wise report view.
     */
    public function childReport()
    {
        $children = Child::with('parent', 'bookings.schedule.vaccine')->get();
        return view('admin.reports.child-wise', compact('children'));
    }

    /**
     * Step-by-Step Logic:
     * 1. Get the target date array of bookings
     * 2. Gather bookings matching the selected date or fetch all grouped by date.
     */
    public function dateReport(Request $request)
    {
        $date = $request->input('date', date('Y-m-d'));
        $bookings = Booking::with(['child', 'schedule.vaccine', 'hospital'])->whereDate('booking_date', $date)->get();
        
        return view('admin.reports.date-wise', compact('bookings', 'date'));
    }
}
