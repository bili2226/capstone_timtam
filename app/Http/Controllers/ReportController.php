<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sparepart;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $totalSpareparts = Sparepart::count();
        $totalStock = Sparepart::sum('stock');
        
        // Calculate total value: sum(stock * price)
        $totalValue = Sparepart::all()->sum(function($item) {
            return $item->stock * $item->price;
        });

        // Group by category for breakdown
        $categories = Sparepart::select('category', DB::raw('count(*) as count'))
            ->groupBy('category')
            ->get();

        return view('reports.index', compact('totalSpareparts', 'totalStock', 'totalValue', 'categories'));
    }
}
