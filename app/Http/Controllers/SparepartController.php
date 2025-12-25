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
     * Display the specified resource.
     */
    public function show(Sparepart $sparepart)
    {
        // Load transactions history
        $sparepart->load(['transactions.user' => function($query) {
            $query->select('id', 'username'); // Optimize user loading
        }]);
        
        // Sort transactions descending by date/id in memory or use query above. 
        // Better to use load with callback for ordering if possible or just fresh query.
        // Let's use simple lazy eager load with sorting.
        $transactions = $sparepart->transactions()->with('user')->latest('date')->latest('id')->get();

        return view('spareparts.show', compact('sparepart', 'transactions'));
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
            'qr_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        // Handle "New" inputs if they replace the specific generic "New" values from dropdown
        // Frontend logic will likely fill the main input name from either select or custom input.
        // Assuming the form sends the final string value in the main fields (category, unit, location).

        if ($request->hasFile('qr_image')) {
            $path = $request->file('qr_image')->store('qr_images', 'public');
            $validated['qr_image'] = $path;
        }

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
            'qr_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('qr_image')) {
            // Delete old image if exists
            if ($sparepart->qr_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($sparepart->qr_image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($sparepart->qr_image);
            }
            $path = $request->file('qr_image')->store('qr_images', 'public');
            $validated['qr_image'] = $path;
        }

        $sparepart->update($validated);

        return redirect()->route('spareparts.index')->with('success', 'Sparepart berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sparepart $sparepart)
    {
        // Delete image if exists
        if ($sparepart->qr_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($sparepart->qr_image)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($sparepart->qr_image);
        }

        $sparepart->delete();

        return redirect()->route('spareparts.index')->with('success', 'Sparepart berhasil dihapus.');
    }
}
