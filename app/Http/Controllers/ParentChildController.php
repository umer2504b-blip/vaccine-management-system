<?php

namespace App\Http\Controllers;

use App\Models\Child;
use Illuminate\Http\Request;

class ParentChildController extends Controller
{
    public function index()
    {
        $children = auth()->user()->children;
        return view('parent.children.index', compact('children'));
    }

    public function create()
    {
        return view('parent.children.create');
    }

    /**
     * Step-by-Step Logic:
     * 1. Validate demographics.
     * 2. Attach authenticated user ID as parent_id.
     * 3. Save child.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'dob' => 'required|date|before_or_equal:today',
            'gender' => 'required|in:male,female,other',
            'blood_group' => 'nullable|string|max:5'
        ]);

        $validated['parent_id'] = auth()->id();

        Child::create($validated);
        
        return redirect()->route('parent.children.index')->with('success', 'Child registered successfully.');
    }
}
