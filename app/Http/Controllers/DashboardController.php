<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sparepart;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSpareparts = Sparepart::count();
        $totalStock = Sparepart::sum('stock');
        $lowStockItems = Sparepart::whereColumn('stock', '<', 'min_stock')->get();
        $lowStockCount = $lowStockItems->count();
        
        // Fetch recent transactions
        $recentTransactions = \App\Models\Transaction::with(['user', 'sparepart'])->latest('date')->latest('id')->take(5)->get(); 

        return view('dashboard', compact('totalSpareparts', 'totalStock', 'lowStockItems', 'lowStockCount', 'recentTransactions'));
    }
}
