<?php

namespace App\Http\Controllers;

use App\Models\StockOut;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockOutController extends Controller
{
    public function index()
    {
        $stockOuts = StockOut::with('product')->latest()->paginate(10);
        return view('stock-outs.index', compact('stockOuts'));
    }

    public function create()
    {
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();
        return view('stock-outs.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'transaction_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($product->stock < $validated['quantity']) {
            throw ValidationException::withMessages([
                'quantity' => 'Stok barang tidak mencukupi. Stok saat ini: ' . $product->stock,
            ]);
        }

        DB::transaction(function () use ($validated, $product) {
            $stockOut = StockOut::create($validated);
            $product->decrement('stock', $stockOut->quantity);
        });

        return redirect()->route('stock-outs.index')->with('success', 'Barang keluar berhasil dicatat.');
    }

    public function show(StockOut $stockOut)
    {
        $stockOut->load('product');
        return view('stock-outs.show', compact('stockOut'));
    }
}
