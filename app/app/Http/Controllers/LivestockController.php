<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Livestock;

class LivestockController extends Controller
{
    /**
     * Display a listing of livestock
     */
    public function index()
    {
        $livestock = Livestock::orderBy('created_at', 'desc')->paginate(15);
        return view('livestock.index', compact('livestock'));
    }

    /**
     * Show the form for creating a new livestock
     */
    public function create()
    {
        return view('livestock.create');
    }

    /**
     * Store a newly created livestock in storage
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'tag_number' => 'nullable|string|max:255',
            'breed' => 'nullable|string|max:255',
            'age' => 'nullable|integer|min:0',
            'weight' => 'nullable|numeric|min:0',
            'health_status' => 'required|string|in:healthy,sick,injured,quarantine',
            'location' => 'nullable|string|max:255',
            'status' => 'required|string|in:active,sold,deceased',
        ]);

        Livestock::create($validated);

        return redirect()->route('livestock.index')->with('success', 'Livestock created successfully.');
    }

    /**
     * Show the form for editing the specified livestock
     */
    public function edit($id)
    {
        $livestock = Livestock::findOrFail($id);
        return view('livestock.edit', compact('livestock'));
    }

    /**
     * Update the specified livestock in storage
     */
    public function update(Request $request, $id)
    {
        $livestock = Livestock::findOrFail($id);

        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'tag_number' => 'nullable|string|max:255',
            'breed' => 'nullable|string|max:255',
            'age' => 'nullable|integer|min:0',
            'weight' => 'nullable|numeric|min:0',
            'health_status' => 'required|string|in:healthy,sick,injured,quarantine',
            'location' => 'nullable|string|max:255',
            'status' => 'required|string|in:active,sold,deceased',
        ]);

        $livestock->update($validated);

        return redirect()->route('livestock.index')->with('success', 'Livestock updated successfully.');
    }

    /**
     * Remove the specified livestock from storage
     */
    public function destroy($id)
    {
        $livestock = Livestock::findOrFail($id);
        $livestock->delete();

        return redirect()->route('livestock.index')->with('success', 'Livestock deleted successfully.');
    }
}
