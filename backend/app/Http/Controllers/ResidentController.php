<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResidentController extends Controller
{
    /**
     * Display a listing of residents.
     */
    public function index()
    {
        $residents = Resident::all(); // Fetch all residents
        return response()->json(['residents' => $residents], 200);
    }

    /**
     * Store a newly created resident.
     */
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'lastname' => 'required|string|max:255',
            'firstname' => 'required|string|max:255',
            'middlename' => 'nullable|string|max:255',
            'address' => 'required|string|max:500',
            'email' => 'nullable|email|unique:residents,email',
            'marital_status' => 'nullable|in:Single,Married,Divorced,Widowed',
            'age' => 'required|integer|min:0',
            'sex' => 'required|in:Male,Female',
            'bday' => 'nullable|date',
            'nationality' => 'nullable|string|max:100',
            'ethnicity' => 'nullable|string|max:100',
            'voter_status' => 'nullable|in:Yes,No',
            'picture' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('picture')) {
            $path = $request->file('picture')->store('residents', 'public');
            $validated['picture'] = $path;
        }

        $resident = Resident::create($validated);

        return response()->json([
            'message' => 'Resident added successfully',
            'resident' => $resident
        ], 201);
    }

    /**
     * Display the specified resident.
     */
    public function show($id)
    {
        $resident = Resident::find($id);
        if (!$resident) {
            return response()->json(['message' => 'Resident not found'], 404);
        }
        return response()->json($resident, 200);
    }

    /**
     * Update the specified resident.
     */
    public function update(Request $request, $id)
    {
        $resident = Resident::find($id);
        if (!$resident) {
            return response()->json(['message' => 'Resident not found'], 404);
        }

        $validated = $request->validate([
            'lastname' => 'sometimes|required|string|max:255',
            'firstname' => 'sometimes|required|string|max:255',
            'middlename' => 'nullable|string|max:255',
            'address' => 'sometimes|required|string|max:500',
            'email' => 'nullable|email|unique:residents,email,' . $id,
            'marital_status' => 'nullable|in:Single,Married,Divorced,Widowed',
            'age' => 'sometimes|required|integer|min:0',
            'sex' => 'sometimes|required|in:Male,Female',
            'bday' => 'nullable|date',
            'nationality' => 'nullable|string|max:100',
            'ethnicity' => 'nullable|string|max:100',
            'voter_status' => 'nullable|in:Yes,No',
            'picture' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        if ($request->hasFile('picture')) {
            // Delete old picture if exists
            if ($resident->picture) {
                Storage::disk('public')->delete($resident->picture);
            }
            $path = $request->file('picture')->store('residents', 'public');
            $validated['picture'] = $path;
        }

        $resident->update($validated);

        return response()->json([
            'message' => 'Resident updated successfully',
            'resident' => $resident
        ], 200);
    }

    /**
     * Remove the specified resident.
     */
    public function destroy($id)
    {
        $resident = Resident::find($id);
        if (!$resident) {
            return response()->json(['message' => 'Resident not found'], 404);
        }

        // Delete picture if exists
        if ($resident->picture) {
            Storage::disk('public')->delete($resident->picture);
        }

        $resident->delete();

        return response()->json(['message' => 'Resident deleted successfully'], 200);
    }
}
