<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Sparepart;
use Carbon\Carbon;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transactions = Transaction::with(['user', 'sparepart'])->latest('date')->latest('id')->get();
        // Just for dropdown in modal
        $spareparts = Sparepart::all();
        // Dropdown data
        $categories = Sparepart::select('category')->distinct()->orderBy('category')->pluck('category');
        $units = Sparepart::select('unit')->distinct()->orderBy('unit')->pluck('unit');
        $locations = Sparepart::select('location')->distinct()->orderBy('location')->pluck('location');

        return view('transactions.index', compact('transactions', 'spareparts', 'categories', 'units', 'locations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi dasar transaksi
        $request->validate([
            'part_number' => 'required|string',
            'type' => 'required|in:Masuk,Keluar',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        // 2. Cek apakah Barang exist
        $sparepart = Sparepart::where('part_number', $request->part_number)->first();

        // 3. Logika Transaksi
        if ($sparepart) {
            // --- BARANG SUDAH ADA ---
            // Update master data jika perlu (opsional, di sini kita skip update nama/harga biar aman)
            
            if ($request->type === 'Keluar') {
                if ($sparepart->stock < $request->quantity) {
                    return back()->withErrors(['quantity' => 'Stok tidak mencukupi. Stok saat ini: ' . $sparepart->stock])->withInput();
                }
                $sparepart->decrement('stock', $request->quantity);
            } else {
                $sparepart->increment('stock', $request->quantity);
            }
        } else {
            // --- BARANG BARU (Belum Ada) ---
            if ($request->type === 'Keluar') {
                return back()->withErrors(['part_number' => 'Barang dengan kode ini belum ada, tidak bisa melakukan transaksi Keluar.'])->withInput();
            }

            // Validasi data master sparepart karena ini barang baru
            $validatedSparepart = $request->validate([
                'name' => 'required|string',
                'category' => 'required|string',
                'unit' => 'required|string',
                'location' => 'required|string',
                'min_stock' => 'required|integer|min:0',
                'price' => 'required|numeric|min:0',
                'supplier' => 'required|string',
            ]);

            // Create Sparepart Baru
            // Stok awal = 0 + quantity transaksi masuk
            $sparepartData = array_merge($validatedSparepart, [
                'part_number' => $request->part_number,
                'stock' => $request->quantity // Set stok langsung dari transaksi pertama
            ]);
            
            $sparepart = Sparepart::create($sparepartData);
        }

        // 4. Catat Transaksi
        Transaction::create([
            'user_id' => auth()->id(),
            'sparepart_id' => $sparepart->id,
            'type' => $request->type,
            'quantity' => $request->quantity,
            'date' => $request->date,
            'notes' => $request->notes,
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil ditambahkan');
    }
    public function destroy(Transaction $transaction)
    {
        // Optional: Revert stock changes if needed? 
        // For now, we simply delete the record as per request "hapus".
        // Implementing stock reversion is safer for integrity:
        
        $sparepart = $transaction->sparepart;
        
        // Revert the stock change
        if ($sparepart) {
            if ($transaction->type === 'Masuk') {
                $sparepart->decrement('stock', $transaction->quantity);
            } else {
                $sparepart->increment('stock', $transaction->quantity);
            }
        }

        $transaction->delete();

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus dan stok telah dikembalikan.');
    }
}
