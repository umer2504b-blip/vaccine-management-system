<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Vaccine;
use Illuminate\Http\Request;

class AdminScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with('vaccine')->latest()->get();
        return view('admin.schedules.index', compact('schedules'));
    }

    public function create()
    {
        $vaccines = Vaccine::where('status', true)->get();
        return view('admin.schedules.create', compact('vaccines'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vaccine_id' => 'required|exists:vaccines,id',
            'age_in_months' => 'required|integer|min:0',
            'dose_number' => 'required|integer|min:1'
        ]);

        Schedule::create($validated);
        return redirect()->route('admin.schedules.index')->with('success', 'Schedule configuration added.');
    }
    
    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('admin.schedules.index')->with('success', 'Schedule deleted.');
    }
}
