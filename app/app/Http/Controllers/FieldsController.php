<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Field;

class FieldsController extends Controller
{
    /**
     * Display a listing of fields
     */
    public function index()
    {
        $fields = Field::orderBy('created_at', 'desc')->paginate(15);
        return view('fields.index', compact('fields'));
    }

    /**
     * Show the form for creating a new field
     */
    public function create()
    {
        return view('fields.create');
    }

    /**
     * Store a newly created field in storage
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'size' => 'required|numeric|min:0',
            'crop_type' => 'nullable|string|max:255',
            'status' => 'required|string|in:active,fallow,maintenance',
            'location' => 'nullable|string',
        ]);

        Field::create($validated);

        return redirect()->route('fields.index')->with('success', 'Field created successfully.');
    }

    /**
     * Show the form for editing the specified field
     */
    public function edit($id)
    {
        $field = Field::findOrFail($id);
        return view('fields.edit', compact('field'));
    }

    /**
     * Update the specified field in storage
     */
    public function update(Request $request, $id)
    {
        $field = Field::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'size' => 'required|numeric|min:0',
            'crop_type' => 'nullable|string|max:255',
            'status' => 'required|string|in:active,fallow,maintenance',
            'location' => 'nullable|string',
        ]);

        $field->update($validated);

        return redirect()->route('fields.index')->with('success', 'Field updated successfully.');
    }

    /**
     * Remove the specified field from storage
     */
    public function destroy($id)
    {
        $field = Field::findOrFail($id);
        $field->delete();

        return redirect()->route('fields.index')->with('success', 'Field deleted successfully.');
    }
}
