<?php

namespace App\Http\Controllers;

use App\Models\Vaccine;
use Illuminate\Http\Request;

class AdminVaccineController extends Controller
{
    /**
     * Step-by-Step Logic:
     * 1. Fetch all vaccines.
     * 2. Return into the vaccines index view.
     */
    public function index()
    {
        $vaccines = Vaccine::latest()->get();
        return view('admin.vaccines.index', compact('vaccines'));
    }

    public function create()
    {
        return view('admin.vaccines.create');
    }

    /**
     * Step-by-Step Logic:
     * 1. Validate the request parameters.
     * 2. Create the vaccine in the database.
     * 3. Redirect back with a success flash message.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:vaccines',
            'description' => 'required|string',
            'status' => 'required|boolean'
        ]);

        Vaccine::create($validated);
        return redirect()->route('admin.vaccines.index')->with('success', 'Vaccine added successfully.');
    }

    public function edit(Vaccine $vaccine)
    {
        return view('admin.vaccines.edit', compact('vaccine'));
    }

    public function update(Request $request, Vaccine $vaccine)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:vaccines,name,'.$vaccine->id,
            'description' => 'required|string',
            'status' => 'required|boolean'
        ]);

        $vaccine->update($validated);
        return redirect()->route('admin.vaccines.index')->with('success', 'Vaccine updated successfully.');
    }

    public function destroy(Vaccine $vaccine)
    {
        $vaccine->delete();
        return redirect()->route('admin.vaccines.index')->with('success', 'Vaccine deleted successfully.');
    }
}
