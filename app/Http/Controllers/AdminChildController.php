<?php

namespace App\Http\Controllers;

use App\Models\Child;
use Illuminate\Http\Request;

class AdminChildController extends Controller
{
    /**
     * Step-by-Step Logic:
     * 1. Retrieve all children from database alongside Parent relations.
     * 2. Return view with children data.
     */
    public function index()
    {
        $children = Child::with('parent')->latest()->get();
        return view('admin.children.index', compact('children'));
    }

    /**
     * Step-by-Step Logic:
     * 1. Retrieve the specific child record by ID.
     * 2. Delete it.
     * 3. Redirect with success message.
     */
    public function destroy(Child $child)
    {
        $child->delete();
        return redirect()->route('admin.children.index')->with('success', 'Child record deleted successfully.');
    }
}
