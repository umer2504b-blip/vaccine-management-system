<?php

namespace App\Http\Controllers;

use App\Models\ParentRequest;
use Illuminate\Http\Request;

class AdminRequestController extends Controller
{
    /**
     * Step-by-Step Logic:
     * 1. Retrieve all parent requests.
     * 2. Pass to view.
     */
    public function index()
    {
        $requests = ParentRequest::with('parent')->latest()->get();
        return view('admin.requests.index', compact('requests'));
    }

    /**
     * Step-by-Step Logic:
     * 1. Change status to either approved or rejected.
     */
    public function updateStatus(Request $request, ParentRequest $parentRequest)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected'
        ]);

        $parentRequest->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Request status updated.');
    }
}
