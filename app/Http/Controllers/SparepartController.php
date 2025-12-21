<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sparepart;

class SparepartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $spareparts = Sparepart::latest()->get();
        
        // Fetch unique values for dropdowns
        $categories = Sparepart::select('category')->distinct()->pluck('category');
        $units = Sparepart::select('unit')->distinct()->pluck('unit');
        $locations = Sparepart::select('location')->distinct()->pluck('location');

        return view('spareparts.index', compact('spareparts', 'categories', 'units', 'locations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'part_number' => 'required|string|unique:spareparts',
            'name' => 'required|string',
            'category' => 'required|string',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string',
            'min_stock' => 'required|integer|min:0',
            'location' => 'required|string',
            'price' => 'required|numeric|min:0',
            'supplier' => 'required|string',
        ]);
        
        // Handle "New" inputs if they replace the specific generic "New" values from dropdown
        // Frontend logic will likely fill the main input name from either select or custom input.
        // Assuming the form sends the final string value in the main fields (category, unit, location).

        Sparepart::create($validated);

        return redirect()->route('spareparts.index')->with('success', 'Sparepart berhasil ditambahkan.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sparepart $sparepart)
    {
        $validated = $request->validate([
            'part_number' => 'required|string|unique:spareparts,part_number,' . $sparepart->id,
            'name' => 'required|string',
            'category' => 'required|string',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string',
            'min_stock' => 'required|integer|min:0',
            'location' => 'required|string',
            'price' => 'required|numeric|min:0',
            'supplier' => 'required|string',
        ]);

        $sparepart->update($validated);

        return redirect()->route('spareparts.index')->with('success', 'Sparepart berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sparepart $sparepart)
    {
        // Placeholder for future delete functionality
    }
}
