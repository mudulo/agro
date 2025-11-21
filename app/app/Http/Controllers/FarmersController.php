<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Farmer;

class FarmersController extends Controller
{
    /**
     * Display a listing of farmers
     */
    public function index()
    {
        $farmers = Farmer::orderBy('created_at', 'desc')->paginate(15);
        return view('farmers.index', compact('farmers'));
    }

    /**
     * Show the form for creating a new farmer
     */
    public function create()
    {
        return view('farmers.create');
    }

    /**
     * Store a newly created farmer in storage
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'status' => 'required|string|in:active,inactive,retired',
            'specialty' => 'nullable|string|max:255',
        ]);

        Farmer::create($validated);

        return redirect()->route('farmers.index')->with('success', 'Farmer created successfully.');
    }

    /**
     * Show the form for editing the specified farmer
     */
    public function edit($id)
    {
        $farmer = Farmer::findOrFail($id);
        return view('farmers.edit', compact('farmer'));
    }

    /**
     * Update the specified farmer in storage
     */
    public function update(Request $request, $id)
    {
        $farmer = Farmer::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'status' => 'required|string|in:active,inactive,retired',
            'specialty' => 'nullable|string|max:255',
        ]);

        $farmer->update($validated);

        return redirect()->route('farmers.index')->with('success', 'Farmer updated successfully.');
    }

    /**
     * Remove the specified farmer from storage
     */
    public function destroy($id)
    {
        $farmer = Farmer::findOrFail($id);
        $farmer->delete();

        return redirect()->route('farmers.index')->with('success', 'Farmer deleted successfully.');
    }
}
