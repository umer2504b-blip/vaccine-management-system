<?php

namespace App\Http\Controllers;

use App\Models\ParentRequest;
use Illuminate\Http\Request;

class ParentRequestController extends Controller
{
    /**
     * View all requests sent by this parent
     */
    public function index()
    {
        $requests = auth()->user()->requests()->latest()->get();
        return view('parent.requests.index', compact('requests'));
    }

    /**
     * Show Request Form
     */
    public function create()
    {
        return view('parent.requests.create');
    }

    /**
     * Save new request
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'details' => 'required|string|max:1000'
        ]);

        ParentRequest::create([
            'parent_id' => auth()->id(),
            'details' => $validated['details'],
            'status' => 'pending'
        ]);

        return redirect()->route('parent.requests.index')->with('success', 'Request sent to admin successfully.');
    }
}
