<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Child;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ParentController extends Controller
{
    /**
     * Step-by-Step Logic:
     * 1. Identify the currently authenticated Parent user.
     * 2. Fetch the children belonging specifically to this parent.
     * 3. Fetch recent bookings associated with this parent.
     * 4. Return the parent dashboard view passing this data.
     */
    public function dashboard()
    {
        $user = auth()->user();
        
        $childrenCount = $user->children()->count();
        $bookingsCount = $user->bookings()->count();
        $recentBookings = $user->bookings()->with(['child', 'schedule.vaccine', 'hospital'])->latest()->take(5)->get();

        return view('parent.dashboard', compact('childrenCount', 'bookingsCount', 'recentBookings'));
    }
}
